<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="mb-8 text-3xl font-bold text-gray-900 dark:text-white">Shopping Cart</h1>

        @if(empty($cart))
            <div class="rounded-lg border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800">
                <p class="mb-4 text-lg text-gray-500">Your cart is empty</p>
                <flux:button href="{{ route('shop.index') }}" wire:navigate variant="primary">
                    Continue Shopping
                </flux:button>
            </div>
        @else
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="space-y-4">
                        @foreach($cart as $key => $item)
                            <div class="flex gap-4 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded bg-gray-100 dark:bg-gray-700">
                                    @if($item['image'])
                                        <img src="{{ $item['image'] }}" alt="{{ $item['product_name'] }}" 
                                             class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center text-4xl">👕</div>
                                    @endif
                                </div>

                                <div class="flex flex-1 flex-col">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3 class="font-semibold text-gray-900 dark:text-white">{{ $item['product_name'] }}</h3>
                                            <p class="text-sm text-gray-500">Size: {{ $item['size'] }}, Color: {{ $item['color'] }}</p>
                                            <p class="mt-1 font-semibold text-blue-600">
                                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <flux:button 
                                            wire:click="removeItem('{{ $key }}')" 
                                            variant="danger" 
                                            size="sm">
                                            ×
                                        </flux:button>
                                    </div>

                                    <div class="mt-4 flex items-center gap-4">
                                        <flux:button 
                                            wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] - 1 }})" 
                                            size="sm" 
                                            variant="ghost">
                                            -
                                        </flux:button>
                                        <span class="font-semibold">{{ $item['quantity'] }}</span>
                                        <flux:button 
                                            wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] + 1 }})" 
                                            size="sm" 
                                            variant="ghost">
                                            +
                                        </flux:button>
                                        <span class="ml-auto font-semibold text-gray-900 dark:text-white">
                                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <flux:button wire:click="clearCart" variant="ghost">
                            Clear Cart
                        </flux:button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Order Summary</h2>

                        <div class="space-y-3 border-b border-gray-200 pb-4 dark:border-gray-700">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Tax (10%)</span>
                                <span class="font-medium">Rp {{ number_format($this->tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                                <span class="font-medium">Calculated at checkout</span>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($this->total, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="mt-6 space-y-3">
                            <flux:button href="{{ route('shop.checkout') }}" wire:navigate variant="primary" class="w-full">
                                Proceed to Checkout
                            </flux:button>
                            <flux:button href="{{ route('shop.index') }}" wire:navigate variant="ghost" class="w-full">
                                Continue Shopping
                            </flux:button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
