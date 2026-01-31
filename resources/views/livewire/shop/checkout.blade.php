<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="mb-8 text-3xl font-bold text-gray-900 dark:text-white">Checkout</h1>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Checkout Form -->
            <div class="lg:col-span-2">
                <form wire:submit="placeOrder" class="space-y-6">
                    <!-- Customer Information -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Customer Information</h2>
                        
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <flux:input wire:model="name" label="Full Name" required />
                            <flux:input wire:model="email" type="email" label="Email" required />
                            <flux:input wire:model="phone" label="Phone Number" required />
                        </div>
                        @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        @error('phone') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <!-- Shipping Address -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Shipping Address</h2>
                        
                        <div class="space-y-4">
                            <flux:input wire:model="address" label="Street Address" required />
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <flux:input wire:model="city" label="City" required />
                                <flux:input wire:model="postalCode" label="Postal Code" />
                            </div>
                        </div>
                        @error('address') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        @error('city') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <!-- Payment Method -->
                    <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Payment Method</h2>
                        
                        <flux:select wire:model="paymentMethod" label="Select Payment Method" required>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="gopay">GoPay</option>
                            <option value="ovo">OVO</option>
                            <option value="dana">DANA</option>
                            <option value="qris">QRIS</option>
                            <option value="virtual_account">Virtual Account</option>
                        </flux:select>
                    </div>

                    <!-- Loyalty Points -->
                    @if($customer && $customer->loyalty_points > 0)
                        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                            <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Loyalty Points</h2>
                            <p class="mb-2 text-sm text-gray-600">
                                You have {{ $customer->loyalty_points }} points (Rp {{ number_format($customer->loyalty_points * 100, 0, ',', '.') }})
                            </p>
                            <flux:input 
                                wire:model.live="loyaltyPointsToUse" 
                                type="number" 
                                min="0" 
                                max="{{ $customer->loyalty_points }}"
                                label="Points to use" />
                        </div>
                    @endif

                    <!-- Place Order Button -->
                    <flux:button type="submit" variant="primary" class="w-full">
                        Place Order
                    </flux:button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Order Summary</h2>

                    <!-- Cart Items -->
                    <div class="mb-4 space-y-3 border-b border-gray-200 pb-4 dark:border-gray-700">
                        @foreach($cart as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">
                                    {{ $item['product_name'] }} ({{ $item['size'] }}, {{ $item['color'] }}) × {{ $item['quantity'] }}
                                </span>
                                <span class="font-medium">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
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
                            <span class="font-medium">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                        </div>
                        @if($loyaltyPointsToUse > 0)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Points Discount</span>
                                <span class="font-medium">-Rp {{ number_format($this->pointsDiscount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span class="text-blue-600 dark:text-blue-400">
                            Rp {{ number_format($this->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
