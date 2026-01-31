<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Shop</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Browse our collection of quality clothing</p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Filters</h2>
                        <flux:button wire:click="clearFilters" size="sm" variant="ghost">Clear</flux:button>
                    </div>

                    <!-- Search -->
                    <div class="mb-6">
                        <flux:input wire:model.live="search" placeholder="Search products..." />
                    </div>

                    <!-- Categories -->
                    <div class="mb-6">
                        <h3 class="mb-3 text-sm font-medium text-gray-900 dark:text-white">Categories</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" wire:model.live="category" value="" class="mr-2">
                                <span class="text-sm">All Categories</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center">
                                    <input type="radio" wire:model.live="category" value="{{ $cat->id }}" class="mr-2">
                                    <span class="text-sm">{{ $cat->name }} ({{ $cat->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Size Filter -->
                    @if($availableSizes->isNotEmpty())
                        <div class="mb-6">
                            <h3 class="mb-3 text-sm font-medium text-gray-900 dark:text-white">Size</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($availableSizes as $s)
                                    <flux:button 
                                        wire:click="$set('size', '{{ $s }}')" 
                                        size="sm"
                                        variant="{{ $size === $s ? 'primary' : 'ghost' }}">
                                        {{ $s }}
                                    </flux:button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Color Filter -->
                    @if($availableColors->isNotEmpty())
                        <div class="mb-6">
                            <h3 class="mb-3 text-sm font-medium text-gray-900 dark:text-white">Color</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($availableColors as $c)
                                    <flux:button 
                                        wire:click="$set('color', '{{ $c }}')" 
                                        size="sm"
                                        variant="{{ $color === $c ? 'primary' : 'ghost' }}">
                                        {{ $c }}
                                    </flux:button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Price Range -->
                    <div class="mb-6">
                        <h3 class="mb-3 text-sm font-medium text-gray-900 dark:text-white">Price Range</h3>
                        <div class="space-y-2">
                            <flux:input wire:model.live="minPrice" type="number" placeholder="Min" />
                            <flux:input wire:model.live="maxPrice" type="number" placeholder="Max" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Sort & View Options -->
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $products->total() }} products found
                    </p>
                    <flux:select wire:model.live="sort">
                        <option value="newest">Newest</option>
                        <option value="popular">Most Popular</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                    </flux:select>
                </div>

                <!-- Products -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($products as $product)
                        <a href="{{ route('shop.product', $product->id) }}" wire:navigate 
                           class="group overflow-hidden rounded-lg border border-gray-200 bg-white transition hover:shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="aspect-square overflow-hidden bg-gray-100 dark:bg-gray-700">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         class="h-full w-full object-cover transition group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-6xl">👕</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $product->category->name }}</p>
                                <h3 class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $product->name }}</h3>
                                <p class="mt-2 text-lg font-bold text-blue-600 dark:text-blue-400">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                                @if($product->variants->where('stock', '>', 0)->count() > 0)
                                    <p class="mt-1 text-xs text-green-600">In Stock</p>
                                @else
                                    <p class="mt-1 text-xs text-red-600">Out of Stock</p>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-gray-500">No products found</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
