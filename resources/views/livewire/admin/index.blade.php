<div>
    <x-page-heading>
        <x-slot name="title">Dashboard</x-slot>
        <x-slot name="description">Overview of your store performance</x-slot>
    </x-page-heading>

    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Revenue -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Revenue</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                            Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Today: Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}
                </p>
            </div>

            <!-- Total Orders -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Orders</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                            {{ number_format($stats['total_orders']) }}
                        </p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Pending: {{ $stats['pending_orders'] }} | Completed: {{ $stats['completed_orders'] }}
                </p>
            </div>

            <!-- Total Products -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Products</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                            {{ number_format($stats['total_products']) }}
                        </p>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Active: {{ $stats['active_products'] }} | Low Stock: {{ $stats['low_stock_products'] }}
                </p>
            </div>

            <!-- Total Customers -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Customers</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                            {{ number_format($stats['total_customers']) }}
                        </p>
                    </div>
                    <div class="rounded-full bg-yellow-100 p-3 dark:bg-yellow-900">
                        <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Users: {{ $stats['total_users'] }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Recent Orders -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Orders</h2>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between border-b border-gray-200 pb-3 dark:border-gray-700">
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $order->order_number }}</p>
                                <p class="text-sm text-gray-500">{{ $order->customer_name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </p>
                                <flux:badge :color="match($order->status) {
                                    'completed' => 'green',
                                    'pending' => 'yellow',
                                    'cancelled' => 'red',
                                    default => 'gray'
                                }">
                                    {{ ucfirst($order->status) }}
                                </flux:badge>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">No orders yet</p>
                    @endforelse
                </div>
                @can('view orders')
                    <div class="mt-4">
                        <flux:button :href="route('cashier.orders')" wire:navigate variant="ghost" class="w-full">
                            View All Orders
                        </flux:button>
                    </div>
                @endcan
            </div>

            <!-- Top Products -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Top Selling Products</h2>
                <div class="space-y-3">
                    @forelse($topProducts as $product)
                        <div class="flex items-center justify-between border-b border-gray-200 pb-3 dark:border-gray-700">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-white">{{ $product->product_name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900 dark:text-white">
                                    {{ number_format($product->total_sold) }} sold
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">No sales data yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        @if($lowStockProducts->count() > 0)
            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-6 dark:border-yellow-800 dark:bg-yellow-900/20">
                <div class="mb-4 flex items-center gap-2">
                    <svg class="h-5 w-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <h2 class="text-lg font-semibold text-yellow-900 dark:text-yellow-100">Low Stock Alert</h2>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($lowStockProducts as $product)
                        <div class="rounded-lg border border-yellow-300 bg-white p-3 dark:border-yellow-700 dark:bg-gray-800">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $product->name }}</p>
                            <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
                            <p class="mt-1 text-sm font-semibold text-red-600">
                                Stock: {{ $product->stock }} units
                            </p>
                        </div>
                    @endforeach
                </div>
                @can('view products')
                    <div class="mt-4">
                        <flux:button :href="route('admin.products.index')" wire:navigate variant="ghost">
                            Manage Products
                        </flux:button>
                    </div>
                @endcan
            </div>
        @endif
    </div>
</div>
