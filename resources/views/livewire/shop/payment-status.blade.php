<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-center dark:border-gray-700 dark:bg-gray-800">
            @if($status === 'success')
                <!-- Success State -->
                <div class="mb-6 text-6xl">✅</div>
                <h1 class="mb-4 text-3xl font-bold text-green-600 dark:text-green-400">Payment Successful!</h1>
                <p class="mb-2 text-lg text-gray-600 dark:text-gray-400">
                    Thank you for your payment
                </p>
                <p class="mb-8 text-sm text-gray-500">
                    Order Number: <strong>{{ $order->order_number }}</strong>
                </p>

                <!-- Order Details -->
                <div class="mb-8 rounded-lg bg-gray-50 p-6 text-left dark:bg-gray-900">
                    <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Order Details</h2>
                    
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">
                                    {{ $item->product_name }} 
                                    @if($item->variant_details)
                                        ({{ $item->variant_details['size'] ?? '' }}, {{ $item->variant_details['color'] ?? '' }})
                                    @endif
                                    × {{ $item->quantity }}
                                </span>
                                <span class="font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 space-y-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Tax</span>
                            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        @if($order->discount > 0)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Discount</span>
                                <span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-gray-200 pt-2 text-lg font-bold dark:border-gray-700">
                            <span>Total Paid</span>
                            <span class="text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($order->loyalty_points_earned > 0)
                    <div class="mb-8 rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                        <p class="text-sm text-green-700 dark:text-green-400">
                            🎉 You earned {{ $order->loyalty_points_earned }} loyalty points!
                        </p>
                    </div>
                @endif

                <div class="space-y-3">
                    <flux:button href="{{ route('shop.index') }}" wire:navigate variant="primary" class="w-full">
                        Continue Shopping
                    </flux:button>
                    <flux:button href="{{ route('dashboard') }}" wire:navigate variant="ghost" class="w-full">
                        View My Orders
                    </flux:button>
                </div>

            @elseif($status === 'pending')
                <!-- Pending State -->
                <div class="mb-6 text-6xl">⏳</div>
                <h1 class="mb-4 text-3xl font-bold text-yellow-600 dark:text-yellow-400">Payment Pending</h1>
                <p class="mb-2 text-lg text-gray-600 dark:text-gray-400">
                    Your payment is being processed
                </p>
                <p class="mb-8 text-sm text-gray-500">
                    Order Number: <strong>{{ $order->order_number }}</strong>
                </p>

                <div class="mb-8 rounded-lg bg-yellow-50 p-6 dark:bg-yellow-900/20">
                    <p class="text-sm text-yellow-700 dark:text-yellow-400">
                        Please complete your payment. We will notify you once the payment is confirmed.
                    </p>
                </div>

                <div class="space-y-3">
                    <flux:button wire:click="checkStatus" variant="primary" class="w-full">
                        Check Payment Status
                    </flux:button>
                    <flux:button href="{{ route('shop.index') }}" wire:navigate variant="ghost" class="w-full">
                        Back to Shop
                    </flux:button>
                </div>

            @else
                <!-- Failed State -->
                <div class="mb-6 text-6xl">❌</div>
                <h1 class="mb-4 text-3xl font-bold text-red-600 dark:text-red-400">Payment Failed</h1>
                <p class="mb-2 text-lg text-gray-600 dark:text-gray-400">
                    Unfortunately, your payment could not be processed
                </p>
                <p class="mb-8 text-sm text-gray-500">
                    Order Number: <strong>{{ $order->order_number }}</strong>
                </p>

                <div class="mb-8 rounded-lg bg-red-50 p-6 dark:bg-red-900/20">
                    <p class="text-sm text-red-700 dark:text-red-400">
                        Please try again or use a different payment method. If the problem persists, contact our support team.
                    </p>
                </div>

                <div class="space-y-3">
                    <flux:button href="{{ route('shop.payment', $order->id) }}" wire:navigate variant="primary" class="w-full">
                        Try Again
                    </flux:button>
                    <flux:button href="{{ route('shop.index') }}" wire:navigate variant="ghost" class="w-full">
                        Back to Shop
                    </flux:button>
                </div>
            @endif
        </div>
    </div>
</div>
