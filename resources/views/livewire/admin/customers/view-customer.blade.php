<div>
    <x-page-heading>
        <x-slot name="title">Customer Details</x-slot>
        <x-slot name="subtitle">{{ $customer->name }}</x-slot>
        <x-slot name="buttons">
            <flux:button href="{{ route('admin.customers.index') }}" wire:navigate variant="ghost" size="sm">
                ← Back to List
            </flux:button>
        </x-slot>
    </x-page-heading>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Customer Info Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow dark:border-gray-700 dark:bg-gray-800">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 dark:text-white">Profile Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</label>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $customer->name }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</label>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $customer->email ?: '-' }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</label>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $customer->phone ?: '-' }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Address</label>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $customer->address ?: '-' }}@if($customer->city), {{ $customer->city }}@endif @if($customer->postal_code)({{ $customer->postal_code }})@endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow dark:border-gray-700 dark:bg-gray-800">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 dark:text-white">Loyalty & Stats</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-3 bg-blue-50 rounded-lg dark:bg-blue-900/20">
                        <label class="text-xs font-medium text-blue-600 uppercase tracking-wider dark:text-blue-400">Points</label>
                        <p class="text-xl font-bold text-blue-900 dark:text-white">{{ number_format($customer->loyalty_points) }}</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg dark:bg-green-900/20">
                        <label class="text-xs font-medium text-green-600 uppercase tracking-wider dark:text-green-400">Total Spent</label>
                        <p class="text-xl font-bold text-green-900 dark:text-white">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg dark:bg-purple-900/20 col-span-2">
                        <label class="text-xs font-medium text-purple-600 uppercase tracking-wider dark:text-purple-400">Total Orders</label>
                        <p class="text-xl font-bold text-purple-900 dark:text-white">{{ number_format($customer->total_orders) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order History -->
        <div class="lg:col-span-2">
            <div class="rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Order History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                                <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Total</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            @forelse($orders as $order)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $order->order_number }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ $order->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <flux:badge :color="match($order->status) {
                                            'completed' => 'green',
                                            'pending' => 'yellow',
                                            'cancelled' => 'red',
                                            default => 'gray'
                                        }">
                                            {{ ucfirst($order->status) }}
                                        </flux:badge>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-gray-900 dark:text-white">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <flux:button href="{{ route('cashier.orders.show', $order->id) }}" wire:navigate size="sm" variant="ghost">
                                            View
                                        </flux:button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                        No orders found for this customer.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
