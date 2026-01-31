<?php

namespace App\Livewire\Shop;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PaymentPage extends Component
{
    public Order $order;
    public ?string $snapToken = null;
    public ?string $clientKey = null;
    public ?string $snapUrl = null;

    public function mount(Order $order, MidtransService $midtrans): void
    {
        $this->order->load(['items.product', 'customer', 'payment', 'shipment']);

        // Get Midtrans configuration
        $this->clientKey = $midtrans->getClientKey();
        $this->snapUrl = $midtrans->getSnapUrl();

        // Create transaction if not already created
        $payment = $this->order->payment()->latest()->first();
        
        if (!$payment || !isset($payment->metadata['snap_token'])) {
            $result = $midtrans->createTransaction($this->order);
            
            if ($result['success']) {
                $this->snapToken = $result['snap_token'];
            } else {
                session()->flash('error', $result['message']);
            }
        } else {
            $this->snapToken = $payment->metadata['snap_token'];
        }
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.payment-page');
    }
}
