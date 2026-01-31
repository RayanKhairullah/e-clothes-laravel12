<?php

namespace App\Livewire\Cashier;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Orders extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public int $perPage = 15;

    public function mount(): void
    {
        $this->authorize('view orders');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        $orders = Order::query()
            ->with(['user', 'items'])
            ->when($this->search, function($q) {
                $q->where('order_number', 'like', "%{$this->search}%")
                  ->orWhere('customer_name', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.cashier.orders', [
            'orders' => $orders,
        ]);
    }
}
