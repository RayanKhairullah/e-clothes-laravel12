<?php

namespace App\Livewire\Shop;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderConfirmation extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order->load(['items.product', 'customer', 'payment', 'shipment']);
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.order-confirmation');
    }
}
