<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-lg border border-gray-200 bg-white p-8 dark:border-gray-700 dark:bg-gray-800">
            <h1 class="mb-6 text-3xl font-bold text-gray-900 dark:text-white">Complete Payment</h1>

            <!-- Order Summary -->
            <div class="mb-8 rounded-lg bg-gray-50 p-6 dark:bg-gray-900">
                <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Order Summary</h2>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Order Number:</span>
                        <span class="font-medium">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Total Amount:</span>
                        <span class="text-lg font-bold text-blue-600 dark:text-blue-400">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            @if($snapToken)
                <!-- Payment Button -->
                <div class="text-center">
                    <button id="pay-button" 
                            class="rounded-lg bg-blue-600 px-8 py-3 text-lg font-semibold text-white hover:bg-blue-700">
                        Pay Now
                    </button>
                    <p class="mt-4 text-sm text-gray-500">
                        You will be redirected to secure payment page
                    </p>
                </div>

                <!-- Midtrans Snap Script -->
                <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
                <script type="text/javascript">
                    document.getElementById('pay-button').onclick = function(){
                        snap.pay('{{ $snapToken }}', {
                            onSuccess: function(result){
                                window.location.href = '{{ route("shop.payment.finish") }}?order_id={{ $order->order_number }}';
                            },
                            onPending: function(result){
                                window.location.href = '{{ route("shop.payment.pending", ["order_id" => $order->order_number]) }}';
                            },
                            onError: function(result){
                                window.location.href = '{{ route("shop.payment.failed", ["order_id" => $order->order_number]) }}';
                            },
                            onClose: function(){
                                alert('You closed the popup without finishing the payment');
                            }
                        });
                    };
                </script>
            @else
                <div class="rounded-lg bg-red-50 p-6 text-center dark:bg-red-900/20">
                    <p class="text-red-600 dark:text-red-400">
                        Failed to initialize payment. Please try again or contact support.
                    </p>
                    <flux:button href="{{ route('shop.cart') }}" wire:navigate class="mt-4">
                        Back to Cart
                    </flux:button>
                </div>
            @endif
        </div>
    </div>
</div>
