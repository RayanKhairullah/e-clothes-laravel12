<div class="min-h-screen bg-white dark:bg-gray-900">
    <!-- Search Header -->
    <div class="border-b border-stone-200 bg-stone-50 py-12 dark:border-gray-700 dark:bg-gray-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="mb-6 text-center text-3xl font-light tracking-wide text-stone-800 dark:text-white">Search results</h1>
            
            <!-- Search Input -->
            <div class="mx-auto max-w-2xl">
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.500ms="search"
                        placeholder="Search..."
                        class="w-full border border-stone-300 bg-white px-4 py-3 pr-20 text-sm focus:border-stone-500 focus:outline-none dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                    />
                    @if($search)
                        <button 
                            wire:click="clearSearch"
                            class="absolute right-12 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 dark:text-gray-500 dark:hover:text-gray-300"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                    <button class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-600 dark:text-gray-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Results -->
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Filter Bar -->
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-stone-200 pb-6 dark:border-gray-700">
            <div class="flex flex-wrap items-center gap-4">
                <span class="text-sm text-stone-600 dark:text-gray-400">Filter:</span>
                
                <!-- Size Filter -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center gap-2 border border-stone-300 bg-white px-4 py-2 text-sm text-stone-700 hover:border-stone-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                    >
                        Size
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition
                        class="absolute left-0 top-full z-10 mt-1 w-48 border border-stone-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
                    >
                        <button wire:click="$set('size', 'S')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">S</button>
                        <button wire:click="$set('size', 'M')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">M</button>
                        <button wire:click="$set('size', 'L')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">L</button>
                        <button wire:click="$set('size', 'XL')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">XL</button>
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center gap-2 border border-stone-300 bg-white px-4 py-2 text-sm text-stone-700 hover:border-stone-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                    >
                        Price
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition
                        class="absolute left-0 top-full z-10 mt-1 w-48 border border-stone-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
                    >
                        <button wire:click="$set('price', 'under-100k')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Under Rp 100,000</button>
                        <button wire:click="$set('price', '100k-250k')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Rp 100,000 - 250,000</button>
                        <button wire:click="$set('price', '250k-500k')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Rp 250,000 - 500,000</button>
                        <button wire:click="$set('price', 'over-500k')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Over Rp 500,000</button>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center gap-2 border border-stone-300 bg-white px-4 py-2 text-sm text-stone-700 hover:border-stone-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                    >
                        Category
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition
                        class="absolute left-0 top-full z-10 mt-1 w-48 border border-stone-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
                    >
                        @foreach($categories as $cat)
                            <button wire:click="$set('category', '{{ $cat->id }}')" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @if($category || $size || $price)
                    <button 
                        wire:click="clearFilters"
                        class="text-sm text-stone-600 underline hover:text-stone-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        Clear filters
                    </button>
                @endif
            </div>

            <!-- Sort By -->
            <div class="flex items-center gap-4">
                <span class="text-sm text-stone-600 dark:text-gray-400">Sort by:</span>
                <select 
                    wire:model.live="sort"
                    class="border border-stone-300 bg-white px-4 py-2 text-sm text-stone-700 focus:border-stone-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                >
                    <option value="relevance">Relevance</option>
                    <option value="newest">Newest</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="name-asc">Name: A to Z</option>
                    <option value="name-desc">Name: Z to A</option>
                </select>
                <span class="text-sm text-stone-600 dark:text-gray-400">{{ $products->total() }} results</span>
            </div>
        </div>

        <!-- Active Filters -->
        @if($search || $category || $size || $price)
            <div class="mb-6 flex flex-wrap items-center gap-2">
                @if($search)
                    <span class="inline-flex items-center gap-2 border border-stone-300 bg-stone-50 px-3 py-1 text-sm text-stone-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        Search: "{{ $search }}"
                        <button wire:click="clearSearch" class="text-stone-500 hover:text-stone-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </span>
                @endif
                @if($category)
                    <span class="inline-flex items-center gap-2 border border-stone-300 bg-stone-50 px-3 py-1 text-sm text-stone-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        Category: {{ $categories->find($category)?->name }}
                        <button wire:click="$set('category', null)" class="text-stone-500 hover:text-stone-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </span>
                @endif
                @if($size)
                    <span class="inline-flex items-center gap-2 border border-stone-300 bg-stone-50 px-3 py-1 text-sm text-stone-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        Size: {{ $size }}
                        <button wire:click="$set('size', null)" class="text-stone-500 hover:text-stone-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </span>
                @endif
                @if($price)
                    <span class="inline-flex items-center gap-2 border border-stone-300 bg-stone-50 px-3 py-1 text-sm text-stone-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        Price: {{ match($price) {
                            'under-100k' => 'Under Rp 100,000',
                            '100k-250k' => 'Rp 100,000 - 250,000',
                            '250k-500k' => 'Rp 250,000 - 500,000',
                            'over-500k' => 'Over Rp 500,000',
                            default => ''
                        } }}
                        <button wire:click="$set('price', null)" class="text-stone-500 hover:text-stone-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </span>
                @endif
            </div>
        @endif

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
                @foreach($products as $product)
                    <a href="{{ route('shop.product', $product) }}" wire:navigate class="group">
                        <div class="relative mb-4 aspect-[3/4] overflow-hidden bg-stone-50 dark:bg-gray-800">
                            <div class="flex h-full items-center justify-center">
                                <span class="text-6xl opacity-50">👕</span>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center bg-stone-900/0 transition-all group-hover:bg-stone-900/10">
                                <span class="translate-y-4 text-xs uppercase tracking-wider text-stone-800 opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                                    View Details
                                </span>
                            </div>
                            @if($product->stock <= 0)
                                <div class="absolute right-2 top-2 bg-stone-800 px-2 py-1 text-xs text-white">Sold Out</div>
                            @endif
                        </div>
                        <div class="text-center">
                            <p class="mb-1 text-xs uppercase tracking-wider text-stone-500 dark:text-gray-400">{{ $product->category->name }}</p>
                            <h3 class="mb-2 font-light text-stone-800 dark:text-white">{{ $product->name }}</h3>
                            <p class="text-sm text-stone-600 dark:text-gray-300">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            @if($product->variants->count() > 0)
                                <div class="mt-2 flex justify-center gap-1">
                                    @foreach($product->variants->take(4) as $variant)
                                        <span class="inline-block h-3 w-3 rounded-full border border-stone-300" 
                                              style="background-color: {{ strtolower($variant->color) }};"
                                              title="{{ $variant->color }}"></span>
                                    @endforeach
                                    @if($product->variants->count() > 4)
                                        <span class="text-xs text-stone-500">+{{ $product->variants->count() - 4 }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="py-16 text-center">
                <div class="mb-4 text-6xl opacity-30">🔍</div>
                <h3 class="mb-2 text-xl font-light text-stone-800 dark:text-white">No results found</h3>
                <p class="text-sm text-stone-600 dark:text-gray-400">Try adjusting your search or filters</p>
            </div>
        @endif
    </div>
</div>
