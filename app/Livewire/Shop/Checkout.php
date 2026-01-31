<?php

namespace App\Livewire\Shop;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Shipment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Checkout extends Component
{
    use LivewireAlert;

    public array $cart = [];

    #[Validate('required|string|min:3')]
    public string $name = '';

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $phone = '';

    #[Validate('required|string')]
    public string $address = '';

    #[Validate('required|string')]
    public string $city = '';

    #[Validate('nullable|string')]
    public string $postalCode = '';

    #[Validate('required|in:bank_transfer,gopay,ovo,dana,qris,virtual_account')]
    public string $paymentMethod = 'bank_transfer';

    public int $loyaltyPointsToUse = 0;
    public ?Customer $customer = null;
    public float $shippingCost = 0;

    public function mount(): void
    {
        $this->cart = session()->get('cart', []);

        if (empty($this->cart)) {
            $this->redirect(route('shop.cart'), navigate: true);
            return;
        }

        // Pre-fill if customer exists
        if (auth()->check() && auth()->user()->email) {
            $this->customer = Customer::where('email', auth()->user()->email)->first();
            if ($this->customer) {
                $this->name = $this->customer->name;
                $this->email = $this->customer->email;
                $this->phone = $this->customer->phone;
                $this->address = $this->customer->address ?? '';
                $this->city = $this->customer->city ?? '';
                $this->postalCode = $this->customer->postal_code ?? '';
            }
        }
    }

    public function placeOrder(): void
    {
        $this->validate();

        if (empty($this->cart)) {
            $this->alert('error', 'Your cart is empty');
            return;
        }

        DB::beginTransaction();
        try {
            // Create or update customer
            $customer = Customer::updateOrCreate(
                ['email' => $this->email],
                [
                    'name' => $this->name,
                    'phone' => $this->phone,
                    'address' => $this->address,
                    'city' => $this->city,
                    'postal_code' => $this->postalCode,
                ]
            );

            // Calculate totals
            $subtotal = $this->getSubtotalProperty();
            $tax = $subtotal * 0.1;
            $pointsDiscount = $this->loyaltyPointsToUse * 100; // 1 point = Rp 100
            $total = $subtotal + $tax + $this->shippingCost - $pointsDiscount;
            $pointsEarned = floor($total / 10000); // 1 point per Rp 10,000

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => auth()->id(),
                'customer_id' => $customer->id,
                'customer_name' => $this->name,
                'customer_email' => $this->email,
                'customer_phone' => $this->phone,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $pointsDiscount,
                'shipping_cost' => $this->shippingCost,
                'total' => $total,
                'payment_method' => $this->paymentMethod,
                'payment_status' => 'pending',
                'status' => 'completed',
                'order_type' => 'online',
                'loyalty_points_earned' => $pointsEarned,
                'loyalty_points_used' => $this->loyaltyPointsToUse,
            ]);

            // Create order items and update stock
            foreach ($this->cart as $item) {
                $variant = ProductVariant::find($item['variant_id']);
                
                if (!$variant || $variant->stock < $item['quantity']) {
                    throw new \Exception('Product ' . $item['product_name'] . ' is out of stock');
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => $item['variant_id'],
                    'product_name' => $item['product_name'],
                    'variant_details' => [
                        'size' => $item['size'],
                        'color' => $item['color'],
                    ],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Reduce stock
                $variant->decrement('stock', $item['quantity']);
            }

            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $this->paymentMethod,
                'payment_gateway' => 'midtrans',
                'amount' => $total,
                'status' => 'pending',
            ]);

            // Create shipment
            Shipment::create([
                'order_id' => $order->id,
                'shipping_cost' => $this->shippingCost,
                'status' => 'pending',
                'recipient_name' => $this->name,
                'recipient_phone' => $this->phone,
                'recipient_address' => $this->address,
                'recipient_city' => $this->city,
                'recipient_postal_code' => $this->postalCode,
            ]);

            // Update customer stats
            $customer->increment('total_orders');
            $customer->increment('total_spent', $total);
            $customer->increment('loyalty_points', $pointsEarned);
            $customer->decrement('loyalty_points', $this->loyaltyPointsToUse);

            DB::commit();

            // Clear cart
            session()->forget('cart');
            $this->dispatch('cart-updated');

            // Redirect to payment page
            $this->redirect(route('shop.payment', $order->id), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->alert('error', 'Failed to place order: ' . $e->getMessage());
        }
    }

    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getTaxProperty(): float
    {
        return $this->getSubtotalProperty() * 0.1;
    }

    public function getPointsDiscountProperty(): float
    {
        return $this->loyaltyPointsToUse * 100;
    }

    public function getTotalProperty(): float
    {
        return $this->getSubtotalProperty() + $this->getTaxProperty() + $this->shippingCost - $this->getPointsDiscountProperty();
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.checkout');
    }
}
