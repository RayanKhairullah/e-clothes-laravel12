<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6">
            <flux:button href="{{ route('cashier.orders') }}" wire:navigate variant="ghost" size="sm">
                ← Back to Orders
            </flux:button>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow dark:border-gray-700 dark:bg-gray-800">
            <!-- Header -->
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Order {{ $order->order_number }}</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($order->customer_email)
                            <flux:button wire:click="sendReceiptEmail" icon="envelope" size="sm">
                                Send Email Receipt
                            </flux:button>
                        @endif
                        <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold 
                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $order->status === 'refunded' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <!-- Order Details -->
            <div class="px-6 py-4">
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Customer</h3>
                        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Cashier</h3>
                        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Method</h3>
                        <p class="mt-1 text-base font-medium capitalize text-gray-900 dark:text-white">
                            {{ str_replace('_', ' ', $order->payment_method) }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Status</h3>
                        <p class="mt-1 text-base font-medium capitalize text-gray-900 dark:text-white">{{ $order->payment_status }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-6">
                    <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Order Items</h3>
                    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Product</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Price</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium uppercase text-gray-500">Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $item->product_name }}</td>
                                        <td class="px-4 py-3 text-right text-sm text-gray-500 dark:text-gray-400">
                                            ${{ number_format($item->price, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-500 dark:text-gray-400">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-medium text-gray-900 dark:text-white">
                                            ${{ number_format($item->subtotal, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="flex justify-end">
                    <div class="w-64 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                            <span class="font-medium">${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Tax:</span>
                            <span class="font-medium">${{ number_format($order->tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Discount:</span>
                            <span class="font-medium">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-2 text-lg font-bold dark:border-gray-700">
                            <span>Total:</span>
                            <span class="text-blue-600 dark:text-blue-400">${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                    <div class="mt-6 rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                        <h3 class="mb-2 text-sm font-medium text-gray-500 dark:text-gray-400">Notes</h3>
                        <p class="text-sm text-gray-900 dark:text-white">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
