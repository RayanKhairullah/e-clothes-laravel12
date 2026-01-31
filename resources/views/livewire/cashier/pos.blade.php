<div class="min-h-screen bg-gray-50 p-6 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl">
        <h1 class="mb-6 text-3xl font-bold text-gray-900 dark:text-white">Point of Sale</h1>
        
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Products Section -->
            <div class="lg:col-span-2">
                <!-- Search and Filters -->
                <div class="mb-4 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                    <flux:input wire:model.live="search" placeholder="Search products..." />
                </div>

                <!-- Category Filters -->
                <div class="mb-4">
                    <div class="flex flex-wrap gap-2">
                        <flux:button wire:click="$set('selectedCategory', null)" 
                                   variant="{{ $selectedCategory === null ? 'primary' : 'ghost' }}" 
                                   size="sm">
                            All
                        </flux:button>
                        @foreach($categories as $category)
                            <flux:button wire:click="$set('selectedCategory', {{ $category->id }})" 
                                       variant="{{ $selectedCategory === $category->id ? 'primary' : 'ghost' }}" 
                                       size="sm">
                                {{ $category->name }}
                            </flux:button>
                        @endforeach
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                    @forelse($products as $product)
                        <div wire:click="addToCart({{ $product->id }})" 
                             class="cursor-pointer rounded-lg border border-gray-200 bg-white p-4 transition hover:shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="mb-2 flex h-24 items-center justify-center rounded bg-gray-100 dark:bg-gray-700">
                                <span class="text-4xl">🛍️</span>
                            </div>
                            <h3 class="mb-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $product->name }}</h3>
                            <p class="mb-1 text-xs text-gray-500 dark:text-gray-400">{{ $product->category->name }}</p>
                            <p class="text-lg font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center text-gray-500">
                            No products found
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Cart Section -->
            <div class="lg:col-span-1">
                <div class="sticky top-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Cart</h2>

                    <div class="mb-4 space-y-4">
                        @forelse($cart as $cartKey => $item)
                            <div class="flex items-center justify-between border-b border-gray-200 pb-3 dark:border-gray-700">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $item['name'] }}</p>
                                    <p class="text-sm text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <flux:button wire:click="updateQuantity('{{ $cartKey }}', {{ $item['quantity'] - 1 }})"
                                               size="sm" variant="ghost">-</flux:button>
                                    <span class="w-8 text-center font-medium">{{ $item['quantity'] }}</span>
                                    <flux:button wire:click="updateQuantity('{{ $cartKey }}', {{ $item['quantity'] + 1 }})"
                                               size="sm" variant="ghost">+</flux:button>
                                    <flux:button wire:click="removeFromCart('{{ $cartKey }}')"
                                               size="sm" variant="danger">×</flux:button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500">Cart is empty</p>
                        @endforelse
                    </div>

                    @if(!empty($cart))
                        <div class="mb-4 space-y-3">
                            <flux:input wire:model="customerName" label="Customer Name (Optional)" placeholder="Enter customer name" />
                            
                            <flux:input wire:model="customerPhone" label="Phone (Optional)" placeholder="08123456789" />
                            
                            <flux:input wire:model="customerEmail" type="email" label="Email (Optional)" placeholder="customer@example.com" />

                            <flux:select wire:model="paymentMethod" label="Payment Method">
                                <option value="cash">Cash</option>
                                <option value="midtrans">Midtrans (Online Payment)</option>
                            </flux:select>

                            <flux:input wire:model.live.number="discount" type="number" step="0.1" label="Discount (%)" />
                        </div>

                        <div class="mb-4 space-y-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                                <span class="font-medium">Rp {{ number_format($this->getSubtotal(), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Tax (10%):</span>
                                <span class="font-medium">Rp {{ number_format($this->getTax(), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Discount ({{ $discount }}%):</span>
                                <span class="font-medium">-Rp {{ number_format($this->getSubtotal() * ($discount / 100), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-2 text-lg font-bold dark:border-gray-700">
                                <span>Total:</span>
                                <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($this->getTotal(), 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            @if($lastOrderId)
                                <div class="flex gap-2">
                                    <flux:button wire:click="printReceipt" variant="primary" class="flex-1" icon="printer">
                                        Print Receipt
                                    </flux:button>
                                    @if($customerEmail)
                                        <flux:button wire:click="sendReceiptEmail" variant="ghost" class="flex-1" icon="envelope">
                                            Email Receipt
                                        </flux:button>
                                    @endif
                                </div>
                                <flux:button wire:click="newTransaction" variant="ghost" class="w-full">
                                    New Transaction
                                </flux:button>
                            @else
                                <flux:button wire:click="openPaymentModal" variant="primary" class="w-full">
                                    Complete Order
                                </flux:button>
                                <flux:button wire:click="clearCart" variant="ghost" class="w-full">
                                    Clear Cart
                                </flux:button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    @if($showPaymentModal)
        <flux:modal wire:model="showPaymentModal" class="space-y-6">
            <div>
                <flux:heading size="lg">Complete Payment</flux:heading>
                <flux:subheading>Total: Rp {{ number_format($this->getTotal(), 0, ',', '.') }}</flux:subheading>
            </div>

            @if($paymentMethod === 'cash')
                <flux:input wire:model.live.number="cashReceived" type="number" label="Cash Received" />
                @if($cashReceived > 0 && $cashReceived >= $this->getTotal())
                    <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                        <p class="text-sm text-green-800 dark:text-green-200">
                            Change: Rp {{ number_format($this->getChange(), 0, ',', '.') }}
                        </p>
                    </div>
                @endif
            @elseif($paymentMethod === 'midtrans')
                <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                    <p class="text-sm text-blue-800 dark:text-blue-200">
                        Click "Confirm Payment" to proceed with Midtrans online payment
                    </p>
                </div>
            @endif

            <div class="flex gap-3">
                <flux:button wire:click="checkout" variant="primary" class="flex-1" :disabled="$processingPayment">
                    @if($processingPayment)
                        Processing...
                    @else
                        Confirm Payment
                    @endif
                </flux:button>
                <flux:button wire:click="closePaymentModal" variant="ghost" :disabled="$processingPayment">
                    Cancel
                </flux:button>
            </div>
        </flux:modal>
    @endif

    <!-- Midtrans Snap Script -->
    <script src="https://app.{{ config('midtrans.environment') === 'production' ? '' : 'sandbox.' }}midtrans.com/snap/snap.js" 
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('open-midtrans-payment', (event) => {
                snap.pay(event.snapToken, {
                    onSuccess: function(result) {
                        @this.dispatch('midtrans-payment-success');
                    },
                    onPending: function(result) {
                        @this.dispatch('midtrans-payment-success');
                    },
                    onError: function(result) {
                        @this.dispatch('midtrans-payment-failed');
                    },
                    onClose: function() {
                        @this.dispatch('midtrans-payment-failed');
                    }
                });
            });

            @this.on('print-receipt', (event) => {
                const orderId = event.orderId;
                const iframe = document.getElementById('receipt-printer');
                iframe.src = `/cashier/receipt-print/${orderId}`;
            });
        });
    </script>

    <iframe id="receipt-printer" style="display:none;"></iframe>
</div>
