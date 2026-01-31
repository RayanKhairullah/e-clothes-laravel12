<?php

namespace App\Livewire\Shop;

use Illuminate\Contracts\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class ShoppingCart extends Component
{
    use LivewireAlert;

    public array $cart = [];

    public function mount(): void
    {
        $this->loadCart();
    }

    #[On('cart-updated')]
    public function loadCart(): void
    {
        $this->cart = session()->get('cart', []);
    }

    public function updateQuantity(string $cartKey, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeItem($cartKey);
            return;
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$cartKey])) {
            // Check stock availability
            $variantId = $cart[$cartKey]['variant_id'];
            $variant = \App\Models\ProductVariant::find($variantId);
            
            if ($variant && $quantity <= $variant->stock) {
                $cart[$cartKey]['quantity'] = $quantity;
                session()->put('cart', $cart);
                $this->loadCart();
                $this->dispatch('cart-updated');
            } else {
                $this->alert('error', 'Not enough stock available');
            }
        }
    }

    public function removeItem(string $cartKey): void
    {
        $cart = session()->get('cart', []);
        unset($cart[$cartKey]);
        session()->put('cart', $cart);
        $this->loadCart();
        $this->dispatch('cart-updated');
        $this->alert('info', 'Item removed from cart');
    }

    public function clearCart(): void
    {
        session()->forget('cart');
        $this->loadCart();
        $this->dispatch('cart-updated');
        $this->alert('info', 'Cart cleared');
    }

    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getTaxProperty(): float
    {
        return $this->subtotal * 0.1;
    }

    public function getTotalProperty(): float
    {
        return $this->subtotal + $this->tax;
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.shopping-cart');
    }
}
