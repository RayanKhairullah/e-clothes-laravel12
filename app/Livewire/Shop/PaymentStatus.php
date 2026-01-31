<?php

namespace App\Livewire\Shop;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PaymentStatus extends Component
{
    public Order $order;
    public string $status = 'pending'; // success, pending, failed
    public ?array $transactionData = null;

    public function mount(string $orderId, string $status, MidtransService $midtrans): void
    {
        $this->status = $status;
        $this->order = Order::where('order_number', $orderId)->firstOrFail();
        $this->order->load(['items.product', 'customer', 'payment', 'shipment']);

        // Get latest transaction status from Midtrans
        $result = $midtrans->getTransactionStatus($orderId);
        if ($result['success']) {
            $this->transactionData = $result['data'];
        }
    }

    public function checkStatus(MidtransService $midtrans): void
    {
        $result = $midtrans->getTransactionStatus($this->order->order_number);
        
        if ($result['success']) {
            $this->transactionData = $result['data'];
            $transactionStatus = $result['data']['transaction_status'] ?? 'pending';
            
            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                $this->status = 'success';
                $this->redirect(route('shop.payment.success', ['order_id' => $this->order->order_number]));
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $this->status = 'failed';
                $this->redirect(route('shop.payment.failed', ['order_id' => $this->order->order_number]));
            }
        }
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.payment-status');
    }
}
