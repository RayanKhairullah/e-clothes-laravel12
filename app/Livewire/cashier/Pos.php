<?php

namespace App\Livewire\Cashier;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class Pos extends Component
{
    use LivewireAlert;

    public array $cart = [];
    public ?int $selectedCategory = null;
    public string $search = '';
    public string $barcodeInput = '';
    public string $customerSearch = '';
    public ?Customer $selectedCustomer = null;
    public array $customerSearchResults = [];
    public bool $showCustomerSearch = false;
    public string $customerName = '';
    public string $customerPhone = '';
    public string $customerEmail = '';
    public string $paymentMethod = 'cash';
    public float $discount = 0;
    public float $cashReceived = 0;
    public bool $showPaymentModal = false;
    public ?int $lastOrderId = null;
    public ?string $midtransSnapToken = null;
    public bool $processingPayment = false;

    public function mount(): void
    {
        $this->authorize('access pos');
    }

    // Barcode Scanner
    public function updatedBarcodeInput(): void
    {
        if (strlen($this->barcodeInput) >= 8) {
            $this->scanBarcode($this->barcodeInput);
            $this->barcodeInput = '';
        }
    }

    #[On('barcode-scanned')]
    public function scanBarcode(string $barcode): void
    {
        // Try to find product variant by barcode
        $variant = ProductVariant::where('barcode', $barcode)->first();
        
        if ($variant) {
            $this->addVariantToCart($variant->id);
            return;
        }

        // Try to find product by SKU
        $product = Product::where('sku', $barcode)->first();
        
        if ($product) {
            $this->addToCart($product->id);
            return;
        }

        $this->alert('error', 'Product not found with barcode: ' . $barcode);
    }

    // Customer Search
    public function updatedCustomerSearch(): void
    {
        if (strlen($this->customerSearch) >= 3) {
            $this->customerSearchResults = Customer::query()
                ->where(function($q) {
                    $q->where('name', 'like', "%{$this->customerSearch}%")
                      ->orWhere('phone', 'like', "%{$this->customerSearch}%")
                      ->orWhere('email', 'like', "%{$this->customerSearch}%");
                })
                ->limit(10)
                ->get()
                ->toArray();
            $this->showCustomerSearch = true;
        } else {
            $this->customerSearchResults = [];
            $this->showCustomerSearch = false;
        }
    }

    public function selectCustomer(int $customerId): void
    {
        $this->selectedCustomer = Customer::find($customerId);
        
        if ($this->selectedCustomer) {
            $this->customerName = $this->selectedCustomer->name;
            $this->customerPhone = $this->selectedCustomer->phone;
            $this->customerEmail = $this->selectedCustomer->email;
            $this->customerSearch = $this->selectedCustomer->name;
            $this->showCustomerSearch = false;
            
            // Apply loyalty points discount if available
            if ($this->selectedCustomer->loyalty_points >= 100) {
                $this->alert('info', "Customer has {$this->selectedCustomer->loyalty_points} loyalty points available");
            }
        }
    }

    public function clearCustomer(): void
    {
        $this->selectedCustomer = null;
        $this->customerName = '';
        $this->customerPhone = '';
        $this->customerEmail = '';
        $this->customerSearch = '';
        $this->showCustomerSearch = false;
    }

    public function addVariantToCart(int $variantId): void
    {
        $variant = ProductVariant::with('product')->findOrFail($variantId);
        $product = $variant->product;

        if (!$product->is_active) {
            $this->alert('error', 'Product is not available');
            return;
        }

        if ($variant->stock <= 0) {
            $this->alert('error', 'Product variant is out of stock');
            return;
        }

        $cartKey = "variant_{$variantId}";

        if (isset($this->cart[$cartKey])) {
            if ($this->cart[$cartKey]['quantity'] >= $variant->stock) {
                $this->alert('error', 'Not enough stock available');
                return;
            }
            $this->cart[$cartKey]['quantity']++;
        } else {
            $this->cart[$cartKey] = [
                'id' => $product->id,
                'variant_id' => $variant->id,
                'name' => $product->name,
                'variant_name' => "{$variant->size} - {$variant->color}",
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'price' => $variant->final_price,
                'quantity' => 1,
                'stock' => $variant->stock,
                'type' => 'variant',
            ];
        }

        $this->alert('success', 'Product added to cart');
    }

    public function addToCart(int $productId): void
    {
        $product = Product::with('variants')->findOrFail($productId);

        if (!$product->is_active) {
            $this->alert('error', 'Product is not available');
            return;
        }

        // If product has variants, add the first available variant
        if ($product->variants->isNotEmpty()) {
            $availableVariant = $product->variants->where('stock', '>', 0)->first();
            if ($availableVariant) {
                $this->addVariantToCart($availableVariant->id);
                return;
            } else {
                $this->alert('error', 'All variants are out of stock');
                return;
            }
        }

        if ($product->stock <= 0) {
            $this->alert('error', 'Product is out of stock');
            return;
        }

        $cartKey = "product_{$productId}";

        if (isset($this->cart[$cartKey])) {
            if ($this->cart[$cartKey]['quantity'] >= $product->stock) {
                $this->alert('error', 'Not enough stock available');
                return;
            }
            $this->cart[$cartKey]['quantity']++;
        } else {
            $this->cart[$cartKey] = [
                'id' => $product->id,
                'variant_id' => null,
                'name' => $product->name,
                'variant_name' => null,
                'sku' => $product->sku,
                'barcode' => null,
                'price' => $product->price,
                'quantity' => 1,
                'stock' => $product->stock,
                'type' => 'product',
            ];
        }

        $this->alert('success', 'Product added to cart');
    }

    public function updateQuantity(string $cartKey, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->cart[$cartKey]);
            return;
        }

        if (isset($this->cart[$cartKey])) {
            if ($quantity > $this->cart[$cartKey]['stock']) {
                $this->alert('error', 'Not enough stock available');
                return;
            }
            $this->cart[$cartKey]['quantity'] = $quantity;
        }
    }

    public function removeFromCart(string $cartKey): void
    {
        unset($this->cart[$cartKey]);
        $this->alert('info', 'Product removed from cart');
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->clearCustomer();
        $this->discount = 0;
        $this->cashReceived = 0;
        $this->alert('info', 'Cart cleared');
    }

    public function openPaymentModal(): void
    {
        if (empty($this->cart)) {
            $this->alert('error', 'Cart is empty');
            return;
        }

        $this->cashReceived = $this->getTotal();
        $this->showPaymentModal = true;
    }

    public function closePaymentModal(): void
    {
        $this->showPaymentModal = false;
        $this->cashReceived = 0;
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            $this->alert('error', 'Cart is empty');
            return;
        }

        if ($this->paymentMethod === 'cash' && $this->cashReceived < $this->getTotal()) {
            $this->alert('error', 'Insufficient cash received');
            return;
        }

        DB::beginTransaction();
        try {
            $subtotal = $this->getSubtotal();
            $tax = $subtotal * 0.1;
            $discountAmount = $subtotal * ($this->discount / 100);
            $total = $subtotal + $tax - $discountAmount;
            $pointsEarned = floor($total / 10000); // 1 point per Rp 10,000

            // Set default values if customer details are empty
            $customerName = $this->customerName ?: 'Walk-in Customer';
            $customerPhone = $this->customerPhone ?: '081234567890';
            $customerEmail = $this->customerEmail ?: 'customer@example.com';

            // Create or update customer
            $customer = null;
            if ($this->selectedCustomer) {
                $customer = $this->selectedCustomer;
            } elseif ($this->customerPhone) {
                $customer = Customer::updateOrCreate(
                    ['phone' => $customerPhone],
                    [
                        'name' => $customerName,
                        'email' => $customerEmail,
                    ]
                );
            }

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => auth()->id(),
                'customer_id' => $customer?->id,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'customer_email' => $customerEmail,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discountAmount,
                'total' => $total,
                'payment_method' => $this->paymentMethod,
                'payment_status' => $this->paymentMethod === 'cash' ? 'paid' : 'pending',
                'status' => $this->paymentMethod === 'cash' ? 'completed' : 'pending',
                'order_type' => 'offline',
                'loyalty_points_earned' => $pointsEarned,
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['name'],
                    'variant_details' => isset($item['variant_name']) ? [
                        'variant' => $item['variant_name'],
                        'sku' => $item['sku'],
                        'barcode' => $item['barcode'] ?? null,
                    ] : null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Update stock
                if ($item['type'] === 'variant') {
                    $variant = ProductVariant::find($item['variant_id']);
                    $variant->decrement('stock', $item['quantity']);
                } else {
                    $product = Product::find($item['id']);
                    $product->decrement('stock', $item['quantity']);
                }
            }

            // Update customer stats
            if ($customer) {
                $customer->increment('total_orders');
                $customer->increment('total_spent', $total);
                $customer->increment('loyalty_points', $pointsEarned);
            }

            DB::commit();

            $this->lastOrderId = $order->id;

            // Handle Midtrans payment
            if ($this->paymentMethod === 'midtrans') {
                $this->processMidtransPayment($order);
            } else {
                $this->alert('success', 'Order completed successfully!');
                $this->closePaymentModal();
                $this->dispatch('print-receipt', orderId: $order->id);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $this->alert('error', 'Failed to process order: ' . $e->getMessage());
        }
    }

    protected function processMidtransPayment(Order $order): void
    {
        try {
            $this->processingPayment = true;
            
            $midtransService = app(\App\Services\MidtransService::class);
            $result = $midtransService->createTransaction($order);
            
            if (!$result['success']) {
                throw new \Exception($result['message'] ?? 'Failed to create transaction');
            }
            
            $this->midtransSnapToken = $result['snap_token'];
            
            // Close the payment modal before opening Midtrans Snap
            $this->showPaymentModal = false;
            $this->processingPayment = false;
            
            // Dispatch event to open Midtrans Snap popup
            $this->dispatch('open-midtrans-payment', snapToken: $result['snap_token']);
            
        } catch (\Exception $e) {
            $this->alert('error', 'Failed to initialize payment: ' . $e->getMessage());
            $this->processingPayment = false;
        }
    }

    #[On('midtrans-payment-success')]
    public function handleMidtransSuccess(): void
    {
        $this->processingPayment = false;
        $this->alert('success', 'Payment completed successfully!');
        
        // Clear cart and reset form
        $this->clearCart();
        
        // Show receipt or redirect
        if ($this->lastOrderId) {
            $this->dispatch('print-receipt', orderId: $this->lastOrderId);
        }
    }

    #[On('midtrans-payment-failed')]
    public function handleMidtransFailed(): void
    {
        $this->processingPayment = false;
        $this->alert('error', 'Payment failed or cancelled');
        
        // Optionally: Update order status to failed
        if ($this->lastOrderId) {
            $order = Order::find($this->lastOrderId);
            if ($order) {
                $order->update([
                    'payment_status' => 'failed',
                    'status' => 'cancelled',
                ]);
            }
        }
    }

    public function sendReceiptEmail(?int $orderId = null): void
    {
        $id = $orderId ?: $this->lastOrderId;
        if (!$id) return;

        $order = Order::find($id);
        if (!$order || !$order->customer_email) {
            $this->alert('error', 'No customer email found for this order');
            return;
        }

        try {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderReceipt($order));
            $this->alert('success', 'Receipt emailed successfully!');
        } catch (\Exception $e) {
            $this->alert('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function printReceipt(): void
    {
        if ($this->lastOrderId) {
            $this->dispatch('print-receipt', orderId: $this->lastOrderId);
        }
    }

    public function viewOrder(): void
    {
        if ($this->lastOrderId) {
            $this->redirect(route('cashier.orders.show', $this->lastOrderId), navigate: true);
        }
    }

    public function newTransaction(): void
    {
        $this->clearCart();
        $this->lastOrderId = null;
    }

    public function getSubtotal(): float
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getTax(): float
    {
        return $this->getSubtotal() * 0.1;
    }

    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discountAmount = $subtotal * ($this->discount / 100);
        return $subtotal + $this->getTax() - $discountAmount;
    }

    public function getChange(): float
    {
        return max(0, $this->cashReceived - $this->getTotal());
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->when($this->selectedCategory, fn($q) => $q->where('category_id', $this->selectedCategory))
            ->when($this->search, function($q) {
                $q->where(function($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                          ->orWhere('sku', 'like', "%{$this->search}%");
                });
            })
            ->get();

        $categories = Category::where('is_active', true)->get();

        return view('livewire.cashier.pos', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
