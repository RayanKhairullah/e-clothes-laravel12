<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <flux:button href="{{ route('shop.index') }}" wire:navigate variant="ghost" size="sm">
                ← Back to Shop
            </flux:button>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Product Images -->
            <div class="space-y-4">
                <!-- Main Image with Zoom -->
                <div class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                    <div class="aspect-square bg-gray-100 dark:bg-gray-700 overflow-hidden cursor-zoom-in">
                        @if($selectedImage)
                            <img src="{{ $selectedImage }}" alt="{{ $product->name }}" 
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-125">
                        @else
                            <div class="flex h-full items-center justify-center text-9xl">👕</div>
                        @endif
                    </div>
                </div>

                <!-- Thumbnails Gallery -->
                @php
                    $allImages = array_filter(array_merge([$product->image], $product->images ?: []));
                @endphp

                @if(count($allImages) > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($allImages as $img)
                            <button 
                                wire:click="$set('selectedImage', '{{ $img }}')"
                                class="aspect-square overflow-hidden rounded-md border-2 {{ $selectedImage === $img ? 'border-blue-600' : 'border-transparent hover:border-gray-300' }} bg-white dark:bg-gray-800">
                                <img src="{{ $img }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <div class="mb-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $product->category->name }}</p>
                    <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>
                    <p class="mt-4 text-3xl font-bold text-blue-600 dark:text-blue-400">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <p class="text-gray-600 dark:text-gray-400">{{ $product->description }}</p>
                </div>

                <!-- Material & Care -->
                @if($product->material || $product->care_instructions)
                    <div class="mb-6 rounded-lg bg-gray-50 p-4 dark:bg-gray-800">
                        @if($product->material)
                            <p class="text-sm"><strong>Material:</strong> {{ $product->material }}</p>
                        @endif
                        @if($product->care_instructions)
                            <p class="mt-2 text-sm"><strong>Care:</strong> {{ $product->care_instructions }}</p>
                        @endif
                    </div>
                @endif

                <!-- Size Selection -->
                @if($this->availableSizes)
                    <div class="mb-6">
                        <div class="mb-2 flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-900 dark:text-white">Size</label>
                            @if($product->size_chart)
                                <button wire:click="$toggle('showSizeChart')" class="text-sm text-blue-600 hover:underline">
                                    Size Chart
                                </button>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($this->availableSizes as $size)
                                <flux:button 
                                    wire:click="$set('selectedSize', '{{ $size }}')"
                                    variant="{{ $selectedSize === $size ? 'primary' : 'ghost' }}">
                                    {{ $size }}
                                </flux:button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Color Selection -->
                @if($this->availableColors)
                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Color</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($this->availableColors as $color)
                                <flux:button 
                                    wire:click="$set('selectedColor', '{{ $color }}')"
                                    variant="{{ $selectedColor === $color ? 'primary' : 'ghost' }}">
                                    {{ $color }}
                                </flux:button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Stock Status -->
                @if($selectedVariant)
                    <div class="mb-6">
                        <p class="text-sm text-green-600">
                            ✓ In Stock ({{ $selectedVariant->stock }} available)
                        </p>
                    </div>
                @elseif($selectedSize && $selectedColor)
                    <div class="mb-6">
                        <p class="text-sm text-red-600">✗ Out of Stock</p>
                    </div>
                @endif

                <!-- Quantity -->
                @if($selectedVariant)
                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Quantity</label>
                        <div class="flex items-center gap-4">
                            <flux:button wire:click="decrementQuantity" variant="ghost">-</flux:button>
                            <span class="text-lg font-semibold">{{ $quantity }}</span>
                            <flux:button wire:click="incrementQuantity" variant="ghost">+</flux:button>
                        </div>
                    </div>
                @endif

                <!-- Add to Cart -->
                <div class="space-y-3">
                    <flux:button 
                        wire:click="addToCart" 
                        variant="primary" 
                        class="w-full"
                        :disabled="!$selectedVariant">
                        Add to Cart
                    </flux:button>
                    <flux:button href="{{ route('shop.cart') }}" wire:navigate variant="ghost" class="w-full">
                        View Cart
                    </flux:button>
                </div>
            </div>
        </div>

        <!-- Size Chart Modal -->
        @if($showSizeChart && $product->size_chart)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" 
                 wire:click="$set('showSizeChart', false)">
                <div class="max-w-2xl rounded-lg bg-white p-6 dark:bg-gray-800" wire:click.stop>
                    <h3 class="mb-4 text-xl font-bold">Size Chart</h3>
                    <p class="whitespace-pre-line text-sm">{{ $product->size_chart }}</p>
                    <flux:button wire:click="$set('showSizeChart', false)" class="mt-4">Close</flux:button>
                </div>
            </div>
        @endif
    </div>
</div>
