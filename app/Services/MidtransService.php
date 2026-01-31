<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $snapUrl;
    protected string $apiUrl;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production');
        $this->snapUrl = config('midtrans.snap_url');
        $this->apiUrl = config('midtrans.api_url');
    }

    /**
     * Create Snap transaction token
     */
    public function createTransaction(Order $order): array
    {
        $params = $this->buildTransactionParams($order);

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($this->snapUrl, $params);

            if ($response->successful()) {
                $data = $response->json();
                
                // Update payment record with token
                $payment = $order->payment()->latest()->first();
                if ($payment) {
                    $payment->update([
                        'transaction_id' => $data['token'],
                        'metadata' => array_merge($payment->metadata ?? [], [
                            'snap_token' => $data['token'],
                            'redirect_url' => $data['redirect_url'] ?? null,
                        ]),
                    ]);
                }

                return [
                    'success' => true,
                    'snap_token' => $data['token'],
                    'redirect_url' => $data['redirect_url'] ?? null,
                ];
            }

            Log::error('Midtrans create transaction failed', [
                'response' => $response->json(),
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'message' => $response->json()['error_messages'][0] ?? 'Failed to create transaction',
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans create transaction exception', [
                'message' => $e->getMessage(),
                'order_id' => $order->id,
            ]);

            return [
                'success' => false,
                'message' => 'Payment gateway error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Build transaction parameters
     */
    protected function buildTransactionParams(Order $order): array
    {
        $customer = $order->customer;

        return [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'billing_address' => [
                    'address' => $customer?->address ?? '',
                    'city' => $customer?->city ?? '',
                    'postal_code' => $customer?->postal_code ?? '',
                    'country_code' => 'IDN',
                ],
                'shipping_address' => [
                    'address' => $order->shipment->first()?->recipient_address ?? '',
                    'city' => $order->shipment->first()?->recipient_city ?? '',
                    'postal_code' => $order->shipment->first()?->recipient_postal_code ?? '',
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => $this->buildItemDetails($order),
            'enabled_payments' => config('midtrans.enabled_payments'),
            'credit_card' => config('midtrans.credit_card'),
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => config('midtrans.expiry.unit'),
                'duration' => config('midtrans.expiry.duration'),
            ],
            'callbacks' => [
                'finish' => config('midtrans.finish_url'),
                'unfinish' => config('midtrans.unfinish_url'),
                'error' => config('midtrans.error_url'),
            ],
        ];
    }

    /**
     * Build item details for transaction
     */
    protected function buildItemDetails(Order $order): array
    {
        $items = [];

        // Add order items
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => $item->product_name,
            ];
        }

        // Add shipping cost
        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Shipping Cost',
            ];
        }

        // Add tax
        if ($order->tax > 0) {
            $items[] = [
                'id' => 'TAX',
                'price' => (int) $order->tax,
                'quantity' => 1,
                'name' => 'Tax (10%)',
            ];
        }

        // Add discount (negative amount)
        if ($order->discount > 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Discount',
            ];
        }

        return $items;
    }

    /**
     * Get transaction status
     */
    public function getTransactionStatus(string $orderId): array
    {
        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->get("{$this->apiUrl}/{$orderId}/status");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to get transaction status',
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans get status exception', [
                'message' => $e->getMessage(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle notification from Midtrans
     */
    public function handleNotification(array $notification): array
    {
        try {
            // Verify signature
            if (!$this->verifySignature($notification)) {
                return [
                    'success' => false,
                    'message' => 'Invalid signature',
                ];
            }

            $orderId = $notification['order_id'];
            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? 'accept';

            $order = Order::where('order_number', $orderId)->first();
            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Order not found',
                ];
            }

            $payment = $order->payment()->latest()->first();
            if (!$payment) {
                return [
                    'success' => false,
                    'message' => 'Payment record not found',
                ];
            }

            // Update payment status based on transaction status
            $this->updatePaymentStatus($payment, $transactionStatus, $fraudStatus, $notification);

            // Update order status
            $this->updateOrderStatus($order, $transactionStatus);

            return [
                'success' => true,
                'message' => 'Notification processed',
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans notification exception', [
                'message' => $e->getMessage(),
                'notification' => $notification,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify notification signature
     */
    protected function verifySignature(array $notification): bool
    {
        $orderId = $notification['order_id'];
        $statusCode = $notification['status_code'];
        $grossAmount = $notification['gross_amount'];
        $serverKey = $this->serverKey;

        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return $signatureKey === ($notification['signature_key'] ?? '');
    }

    /**
     * Update payment status
     */
    protected function updatePaymentStatus(Payment $payment, string $transactionStatus, string $fraudStatus, array $notification): void
    {
        $status = 'pending';
        $paidAt = null;

        if ($transactionStatus == 'capture') {
            $status = ($fraudStatus == 'accept') ? 'paid' : 'pending';
            $paidAt = $fraudStatus == 'accept' ? now() : null;
        } elseif ($transactionStatus == 'settlement') {
            $status = 'paid';
            $paidAt = now();
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $status = 'failed';
        } elseif ($transactionStatus == 'pending') {
            $status = 'pending';
        } elseif ($transactionStatus == 'refund') {
            $status = 'refunded';
        }

        $payment->update([
            'status' => $status,
            'paid_at' => $paidAt,
            'metadata' => array_merge($payment->metadata ?? [], [
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $notification['payment_type'] ?? null,
                'transaction_time' => $notification['transaction_time'] ?? null,
                'settlement_time' => $notification['settlement_time'] ?? null,
            ]),
        ]);
    }

    /**
     * Update order status
     */
    protected function updateOrderStatus(Order $order, string $transactionStatus): void
    {
        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $order->update(['payment_status' => 'paid']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $order->update(['payment_status' => 'failed']);
        } elseif ($transactionStatus == 'refund') {
            $order->update([
                'payment_status' => 'refunded',
                'status' => 'refunded',
            ]);
        }
    }

    /**
     * Cancel transaction
     */
    public function cancelTransaction(string $orderId): array
    {
        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->post("{$this->apiUrl}/{$orderId}/cancel");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to cancel transaction',
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans cancel transaction exception', [
                'message' => $e->getMessage(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Refund transaction
     */
    public function refundTransaction(string $orderId, ?float $amount = null): array
    {
        try {
            $payload = $amount ? ['refund_amount' => (int) $amount] : [];

            $response = Http::withBasicAuth($this->serverKey, '')
                ->post("{$this->apiUrl}/{$orderId}/refund", $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to refund transaction',
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans refund transaction exception', [
                'message' => $e->getMessage(),
                'order_id' => $orderId,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get client key for frontend
     */
    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    /**
     * Get Snap URL for frontend
     */
    public function getSnapUrl(): string
    {
        return $this->isProduction 
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }
}
