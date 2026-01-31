<?php

namespace App\Livewire\Cashier;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderDetail extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->authorize('view orders');
        $this->order->load(['items.product', 'user']);
    }

    public function sendReceiptEmail(): void
    {
        if (!$this->order->customer_email) {
            $this->alert('error', 'No customer email found for this order');
            return;
        }

        try {
            \Illuminate\Support\Facades\Mail::to($this->order->customer_email)->send(new \App\Mail\OrderReceipt($this->order));
            $this->alert('success', 'Receipt emailed successfully!');
        } catch (\Exception $e) {
            $this->alert('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.cashier.order-detail');
    }
}
