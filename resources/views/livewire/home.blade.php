<div class="min-h-screen bg-white dark:bg-gray-900">
    <!-- Hero Section - Image Slider -->
    <div class="relative overflow-hidden bg-stone-100 dark:bg-gray-800" x-data="{ currentSlide: 0, slides: 3 }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % slides }, 5000)">
        
        <!-- Spacer Image (Preserves Height) -->
        <img src="{{ asset('images/slideroneclothes.webp') }}" alt="Spacer" class="w-full h-auto opacity-0 pointer-events-none relative z-0">

        <!-- Slides Container -->
        <div class="absolute inset-0 z-0">
            <!-- Slide 1 -->
            <div x-show="currentSlide === 0" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-700"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 w-full h-full">
                <img src="{{ asset('images/slideroneclothes.webp') }}" alt="Slider 1" class="w-full h-full object-cover">
            </div>

            <!-- Slide 2 -->
            <div x-show="currentSlide === 1" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-700"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak
                 class="absolute inset-0 w-full h-full">
                <img src="{{ asset('images/slidertwoclothes.webp') }}" alt="Slider 2" class="w-full h-full object-cover">
            </div>

            <!-- Slide 3 -->
            <div x-show="currentSlide === 2" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-700"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak
                 class="absolute inset-0 w-full h-full">
                <img src="{{ asset('images/sliderthreeclothes.webp') }}" alt="Slider 3" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Previous Button -->
        <button @click="currentSlide = currentSlide === 0 ? slides - 1 : currentSlide - 1" 
                class="absolute left-6 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-stone-800 transition hover:bg-white shadow-sm dark:bg-gray-800/90 dark:text-white">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Next Button -->
        <button @click="currentSlide = (currentSlide + 1) % slides" 
                class="absolute right-6 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-stone-800 transition hover:bg-white shadow-sm dark:bg-gray-800/90 dark:text-white">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Navigation Dots -->
        <div class="absolute bottom-8 left-1/2 flex -translate-x-1/2 gap-3 z-10">
            <template x-for="i in Array.from({length: slides}, (_, i) => i)">
                <button @click="currentSlide = i" 
                        :class="currentSlide === i ? 'bg-white w-4' : 'bg-white/50 w-2'" 
                        class="h-2 rounded-full transition-all duration-300"></button>
            </template>
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
        <div class="mb-20 text-center">
            <h2 class="text-3xl font-light tracking-[0.15em] text-stone-800 dark:text-white uppercase">Best Seller</h2>
            <div class="mx-auto mt-6 h-[1.5px] w-12 bg-stone-300"></div>
        </div>

        <div class="grid grid-cols-2 gap-x-8 gap-y-12 md:grid-cols-4">
            @foreach($bestSellers as $product)
                <a href="{{ route('shop.product', $product) }}" wire:navigate class="group">
                    <div class="relative mb-6 aspect-[3/4] overflow-hidden bg-stone-50 dark:bg-gray-800">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <span class="text-6xl opacity-20">👕</span>
                            </div>
                        @endif
                    </div>
                    <div class="text-center">
                        <h3 class="text-[11px] font-medium uppercase tracking-[0.2em] text-stone-800 dark:text-white">
                            {{ $product->name }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Banner Section -->
    <div class="w-full">
        <img src="{{ asset('images/WEB_6_3d264320-b5d6-4ae7-a8c6-96db1b1bae97.webp') }}" alt="Threads of Serenity" class="w-full h-auto block">
    </div>

    <!-- Featured Collection -->
    <div class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-16 flex items-end justify-between">
                <div>
                    <h2 class="text-3xl font-light tracking-[0.1em] text-stone-800 dark:text-white">Featured Collection</h2>
                    <div class="mt-6 h-[1.5px] w-12 bg-stone-300"></div>
                </div>
                <a href="{{ route('shop.index') }}" 
                   wire:navigate
                   class="mb-1 text-[10px] font-medium uppercase tracking-[0.2em] text-stone-500 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white transition-colors">
                    View All Explore →
                </a>
            </div>

            <div class="grid grid-cols-2 gap-x-8 gap-y-12 md:grid-cols-3 lg:grid-cols-4">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('shop.product', $product) }}" wire:navigate class="group">
                        <div class="relative mb-6 aspect-[3/4] overflow-hidden bg-stone-50 dark:bg-gray-800">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <span class="text-6xl opacity-20">👕</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-stone-900/0 transition-all duration-300 group-hover:bg-stone-900/5"></div>
                            @if($product->stock <= 0)
                                <div class="absolute right-0 top-0 bg-stone-800 px-3 py-1.5 text-[10px] uppercase tracking-widest text-white">Sold Out</div>
                            @endif
                        </div>
                        <div class="text-center">
                            <h3 class="mb-2 text-[11px] font-medium uppercase tracking-widest text-stone-800 dark:text-white">{{ $product->name }}</h3>
                            <p class="text-sm font-light text-stone-500 dark:text-gray-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- New Arrivals -->
    <div class="bg-stone-50/50 py-24 dark:bg-gray-800/30">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-16 text-center">
                <h2 class="text-3xl font-light tracking-[0.1em] text-stone-800 dark:text-white">New Arrivals</h2>
                <div class="mx-auto mt-6 h-[1.5px] w-12 bg-stone-300"></div>
            </div>

            <div class="grid grid-cols-2 gap-x-8 gap-y-12 md:grid-cols-4">
                @foreach($newArrivals as $product)
                    <a href="{{ route('shop.product', $product) }}" wire:navigate class="group">
                        <div class="relative mb-6 aspect-[3/4] overflow-hidden bg-white dark:bg-gray-900 shadow-sm transition-shadow duration-300 group-hover:shadow-md">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <span class="text-6xl opacity-20">🆕</span>
                                </div>
                            @endif
                            <div class="absolute left-0 top-0 bg-stone-800 px-3 py-1.5 text-[10px] uppercase tracking-widest text-white">New</div>
                        </div>
                        <div class="text-center">
                            <h3 class="mb-2 text-[11px] font-medium uppercase tracking-widest text-stone-800 dark:text-white">{{ $product->name }}</h3>
                            <p class="text-sm font-light text-stone-500 dark:text-gray-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Newsletter (CTA) -->
    <div class="bg-white pt-24 pb-0 dark:bg-gray-900 border-t border-stone-50 dark:border-gray-800">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-[28px] font-light tracking-[0.05em] text-stone-800 dark:text-white">Get 10% off your cart right now</h2>
            <p class="mt-4 text-[13px] font-light leading-relaxed text-stone-500 dark:text-gray-400">Be the first to know about new collections and exclusive offers.</p>
            
            <div class="mx-auto mt-12 max-w-md">
                <div class="flex items-center border border-stone-300 px-4 py-3 dark:border-gray-700 transition-colors focus-within:border-stone-800 dark:focus-within:border-stone-400">
                    <input type="email" placeholder="Email" 
                        class="w-full bg-transparent text-sm font-light placeholder-stone-400 focus:outline-none dark:text-white" />
                    <button class="ml-2 transition hover:translate-x-1 duration-300">
                        <svg class="h-5 w-5 text-stone-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
