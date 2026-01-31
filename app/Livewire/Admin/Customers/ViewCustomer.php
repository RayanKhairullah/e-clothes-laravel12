<?php

namespace App\Livewire\Admin\Customers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ViewCustomer extends Component
{
    use WithPagination;

    public Customer $customer;

    public function mount(Customer $customer): void
    {
        $this->authorize('view users'); // Using view users permission for now or create a new one
        $this->customer = $customer;
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        $orders = Order::where('customer_id', $this->customer->id)
            ->latest()
            ->paginate(10);

        return view('livewire.admin.customers.view-customer', [
            'orders' => $orders,
        ]);
    }
}
