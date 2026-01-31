<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-gray-900">

<!-- Top Announcement Bar -->
<div class="relative overflow-hidden bg-stone-200 py-3 dark:bg-gray-800">
    <div class="animate-marquee whitespace-nowrap text-center text-xs uppercase tracking-wider text-stone-700 dark:text-gray-300">
        Free Shipping on Orders Over Rp 500,000 | Quality Clothing for Everyone
    </div>
</div>

<style>
@keyframes marquee {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

.animate-marquee {
    display: inline-block;
    animation: marquee 20s linear infinite;
}
</style>

<!-- Navigation Header -->
<header class="sticky top-0 z-50 border-b border-stone-200 bg-white dark:border-gray-700 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-light tracking-wide text-stone-800 dark:text-white">
                    E-CLOTHES
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden items-center space-x-8 md:flex">
                <a href="{{ route('shop.index') }}" 
                   class="text-sm uppercase tracking-wider text-stone-700 transition hover:text-stone-900 dark:text-gray-300 dark:hover:text-white {{ request()->routeIs('shop.*') ? 'font-semibold' : '' }}">
                    Shop
                </a>
                <a href="{{ route('shop.index') }}?new=1" 
                   class="text-sm uppercase tracking-wider text-stone-700 transition hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    New In
                </a>
                <a href="{{ route('shop.index') }}?bestseller=1" 
                   class="text-sm uppercase tracking-wider text-stone-700 transition hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    Best Seller
                </a>
                
                <!-- Collections Mega Menu -->
                <div class="group relative">
                    <button class="flex items-center text-sm uppercase tracking-wider text-stone-700 transition hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                        Collections
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Full Width Mega Menu Dropdown -->
                    <div class="invisible fixed left-0 right-0 top-[calc(theme(spacing.20)+theme(spacing.10))] z-40 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <div class="border-b border-stone-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                                <div class="grid grid-cols-4 gap-8">
                                    <!-- Column 1: All Clothing -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">All Clothing</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?type=tops" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Tops</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=tunics" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Tunics</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=dresses" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Dresses</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=bottoms" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Bottoms</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=outerwear" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Outerwear</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=innerwear" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Innerwear</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=outfit" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Outfit Set</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 2: Hijab -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">Hijab</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?category=4" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Scarves</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=pashmina" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Pashmina</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 3: Accessories -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">Accessories & Prayer Set</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?category=4" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Brooch</a></li>
                                            <li><a href="{{ route('shop.index') }}?type=prayer" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Prayer Set</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 4: Perfumes -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">Perfumes</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?type=perfume" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">All Perfumes</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Mega Menu -->
                <div class="group relative">
                    <button class="flex items-center text-sm uppercase tracking-wider text-stone-700 transition hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                        Category
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Full Width Mega Menu Dropdown -->
                    <div class="invisible fixed left-0 right-0 top-[calc(theme(spacing.20)+theme(spacing.10))] z-40 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <div class="border-b border-stone-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                                <div class="grid grid-cols-4 gap-8">
                                    <!-- Column 1: Main Categories -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">Shop by Category</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?category=1" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Men's Clothing</a></li>
                                            <li><a href="{{ route('shop.index') }}?category=2" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Women's Clothing</a></li>
                                            <li><a href="{{ route('shop.index') }}?category=3" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Kids' Clothing</a></li>
                                            <li><a href="{{ route('shop.index') }}?category=4" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Accessories</a></li>
                                            <li><a href="{{ route('shop.index') }}?category=5" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Footwear</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 2: By Style -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">By Style</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?style=casual" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Casual</a></li>
                                            <li><a href="{{ route('shop.index') }}?style=formal" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Formal</a></li>
                                            <li><a href="{{ route('shop.index') }}?style=sport" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Sport</a></li>
                                            <li><a href="{{ route('shop.index') }}?style=traditional" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Traditional</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 3: By Season -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">By Season</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?season=summer" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Summer Collection</a></li>
                                            <li><a href="{{ route('shop.index') }}?season=winter" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Winter Collection</a></li>
                                            <li><a href="{{ route('shop.index') }}?season=spring" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Spring Collection</a></li>
                                            <li><a href="{{ route('shop.index') }}?season=fall" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Fall Collection</a></li>
                                        </ul>
                                    </div>

                                    <!-- Column 4: Special -->
                                    <div>
                                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-800 dark:text-white">Special</h3>
                                        <ul class="space-y-2">
                                            <li><a href="{{ route('shop.index') }}?special=bestseller" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Best Sellers</a></li>
                                            <li><a href="{{ route('shop.index') }}?special=new" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">New Arrivals</a></li>
                                            <li><a href="{{ route('shop.index') }}?special=trending" class="text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white">Trending Now</a></li>
                                            <li><a href="{{ route('shop.index') }}?special=sale" class="text-sm text-red-600 hover:text-red-700 dark:text-red-400">On Sale</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('shop.index') }}?sale=1" 
                   class="text-sm uppercase tracking-wider text-red-600 transition hover:text-red-700 dark:text-red-400">
                    Sale
                </a>
            </nav>

            <!-- Right Side Icons -->
            <div class="flex items-center space-x-4">
                <!-- Theme Toggle -->
                <button onclick="toggleTheme()" class="text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <!-- Search Icon -->
                <button onclick="document.getElementById('searchModal').classList.remove('hidden'); document.getElementById('searchInput').focus();" class="text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- User Icon -->
                @auth
                    <div class="relative group">
                        <button class="text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>
                        <div class="invisible absolute right-0 top-full mt-2 w-48 bg-white opacity-0 shadow-lg transition-all group-hover:visible group-hover:opacity-100 dark:bg-gray-800">
                            @can('access dashboard')
                                <a href="{{ route('admin.index') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Admin Dashboard</a>
                            @endcan
                            @can('access pos')
                                <a href="{{ route('cashier.pos') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">POS System</a>
                            @endcan
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">My Account</a>
                            <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-stone-700 hover:bg-stone-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>
                @endauth

                <!-- Cart Icon -->
                <a href="{{ route('shop.cart') }}" class="relative text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    @if(session()->has('cart') && count(session('cart')) > 0)
                        <span class="absolute -right-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-stone-800 text-xs text-white">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle" class="md:hidden text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden border-t border-stone-200 bg-white dark:border-gray-700 dark:bg-gray-900 md:hidden">
        <div class="space-y-1 px-4 pb-3 pt-2">
            <a href="{{ route('shop.index') }}" class="block py-2 text-sm uppercase tracking-wider text-stone-700 dark:text-gray-300">Shop</a>
            <a href="{{ route('shop.index') }}?category=1" class="block py-2 text-sm uppercase tracking-wider text-stone-700 dark:text-gray-300">New In</a>
            <a href="{{ route('shop.index') }}" class="block py-2 text-sm uppercase tracking-wider text-stone-700 dark:text-gray-300">Best Seller</a>
            <a href="{{ route('shop.index') }}" class="block py-2 text-sm uppercase tracking-wider text-red-600">Sale</a>
            <div class="border-t border-stone-200 pt-2 dark:border-gray-700">
                <p class="py-2 text-xs font-semibold uppercase tracking-wider text-stone-500">Collections</p>
                <a href="{{ route('shop.index') }}?category=1" class="block py-2 pl-4 text-sm text-stone-700 dark:text-gray-300">Men's Clothing</a>
                <a href="{{ route('shop.index') }}?category=2" class="block py-2 pl-4 text-sm text-stone-700 dark:text-gray-300">Women's Clothing</a>
                <a href="{{ route('shop.index') }}?category=3" class="block py-2 pl-4 text-sm text-stone-700 dark:text-gray-300">Kids' Clothing</a>
                <a href="{{ route('shop.index') }}?category=4" class="block py-2 pl-4 text-sm text-stone-700 dark:text-gray-300">Accessories</a>
                <a href="{{ route('shop.index') }}?category=5" class="block py-2 pl-4 text-sm text-stone-700 dark:text-gray-300">Footwear</a>
            </div>
        </div>
    </div>
</header>

<!-- Main Content (No margins/padding) -->
<main class="min-h-screen">
    {{ $slot }}
</main>

<!-- Search Modal -->
<div id="searchModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeSearchModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative min-h-screen">
        <div class="mx-auto max-w-3xl px-4 pt-20">
            <div class="relative bg-white shadow-2xl dark:bg-gray-900">
                <!-- Search Input -->
                <div class="border-b border-stone-200 p-4 dark:border-gray-700">
                    <div class="relative">
                        <input 
                            id="searchInput"
                            type="text" 
                            placeholder="Search..."
                            oninput="handleSearchInput(this.value)"
                            onkeydown="if(event.key === 'Enter') goToSearchPage()"
                            class="w-full border-0 bg-transparent py-3 pl-4 pr-20 text-lg focus:outline-none focus:ring-0 dark:text-white"
                        />
                        <button 
                            id="clearBtn"
                            onclick="clearSearch()"
                            class="absolute right-12 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 dark:text-gray-500 dark:hover:text-gray-300 hidden"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <button 
                            onclick="goToSearchPage()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-600 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white"
                        >
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                        <button 
                            onclick="closeSearchModal()"
                            class="absolute -right-12 top-1/2 -translate-y-1/2 text-white hover:text-stone-300"
                        >
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Results -->
                <div id="searchResults" class="max-h-[60vh] overflow-y-auto">
                    <!-- Loading State -->
                    <div id="loadingState" class="p-8 text-center hidden">
                        <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-stone-300 border-t-stone-800"></div>
                    </div>

                    <!-- Results Container - Two Column Layout -->
                    <div id="resultsContainer" class="hidden">
                        <div class="grid grid-cols-2 gap-0">
                            <!-- Left Column: Suggestions -->
                            <div id="suggestionsSection" class="border-r border-stone-200 p-6 dark:border-gray-700 hidden">
                                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-gray-400">Suggestions</h3>
                                <div id="suggestionsList" class="space-y-3"></div>
                            </div>

                            <!-- Right Column: Products -->
                            <div id="productsSection" class="p-6 hidden">
                                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-gray-400">Products</h3>
                                <div id="productsList" class="space-y-4"></div>
                            </div>
                        </div>

                        <!-- View All Results -->
                        <div class="border-t border-stone-200 p-4 dark:border-gray-700">
                            <button 
                                onclick="goToSearchPage()"
                                class="flex w-full items-center justify-center gap-2 text-sm text-stone-600 hover:text-stone-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                <span id="searchForText">Search for results</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- No Results -->
                    <div id="noResults" class="p-8 text-center hidden">
                        <div class="mb-2 text-4xl opacity-30">🔍</div>
                        <p class="text-sm text-stone-600 dark:text-gray-400">No results found</p>
                    </div>

                    <!-- Initial State -->
                    <div id="initialState" class="p-8 text-center">
                        <div class="mb-2 text-4xl opacity-30">🔍</div>
                        <p class="text-sm text-stone-600 dark:text-gray-400">Start typing to search...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let searchTimeout;
let currentSearchQuery = '';

function closeSearchModal() {
    document.getElementById('searchModal').classList.add('hidden');
    document.getElementById('searchInput').value = '';
    clearSearch();
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    currentSearchQuery = '';
    document.getElementById('clearBtn').classList.add('hidden');
    showInitialState();
}

function showInitialState() {
    document.getElementById('loadingState').classList.add('hidden');
    document.getElementById('resultsContainer').classList.add('hidden');
    document.getElementById('noResults').classList.add('hidden');
    document.getElementById('initialState').classList.remove('hidden');
}

function showLoading() {
    document.getElementById('initialState').classList.add('hidden');
    document.getElementById('resultsContainer').classList.add('hidden');
    document.getElementById('noResults').classList.add('hidden');
    document.getElementById('loadingState').classList.remove('hidden');
}

function showResults() {
    document.getElementById('initialState').classList.add('hidden');
    document.getElementById('loadingState').classList.add('hidden');
    document.getElementById('noResults').classList.add('hidden');
    document.getElementById('resultsContainer').classList.remove('hidden');
}

function showNoResults() {
    document.getElementById('initialState').classList.add('hidden');
    document.getElementById('loadingState').classList.add('hidden');
    document.getElementById('resultsContainer').classList.add('hidden');
    document.getElementById('noResults').classList.remove('hidden');
}

function handleSearchInput(value) {
    currentSearchQuery = value;
    
    // Show/hide clear button
    if (value) {
        document.getElementById('clearBtn').classList.remove('hidden');
    } else {
        document.getElementById('clearBtn').classList.add('hidden');
    }
    
    // Update search for text
    document.getElementById('searchForText').textContent = value ? `Search for '${value}'` : 'Search for results';
    
    if (value.length < 2) {
        showInitialState();
        return;
    }
    
    // Debounce search
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch(value);
    }, 300);
}

async function performSearch(query) {
    showLoading();
    
    try {
        const response = await fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.suggestions.length === 0 && data.products.length === 0) {
            showNoResults();
            return;
        }
        
        // Display suggestions
        const suggestionsList = document.getElementById('suggestionsList');
        const suggestionsSection = document.getElementById('suggestionsSection');
        if (data.suggestions.length > 0) {
            suggestionsList.innerHTML = data.suggestions.map(suggestion => 
                `<a href="/shop/search?q=${encodeURIComponent(suggestion)}" class="block text-sm text-stone-700 hover:text-stone-900 dark:text-gray-300 dark:hover:text-white">${suggestion}</a>`
            ).join('');
            suggestionsSection.classList.remove('hidden');
        } else {
            suggestionsSection.classList.add('hidden');
        }
        
        // Display products with images
        const productsList = document.getElementById('productsList');
        const productsSection = document.getElementById('productsSection');
        if (data.products.length > 0) {
            productsList.innerHTML = data.products.map(product => `
                <a href="/shop/product/${product.id}" class="flex items-start gap-3 hover:opacity-80 transition">
                    <div class="h-20 w-20 flex-shrink-0 bg-stone-100 dark:bg-gray-800 flex items-center justify-center overflow-hidden">
                        <span class="text-3xl">👕</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-light text-stone-800 dark:text-white line-clamp-2 mb-1">${product.name}</p>
                        <p class="text-xs text-stone-500 dark:text-gray-400 mb-1">${product.category}</p>
                        <p class="text-sm font-medium text-stone-700 dark:text-gray-300">Rp ${product.price.toLocaleString('id-ID')}</p>
                    </div>
                </a>
            `).join('');
            productsSection.classList.remove('hidden');
        } else {
            productsSection.classList.add('hidden');
        }
        
        showResults();
    } catch (error) {
        console.error('Search error:', error);
        showNoResults();
    }
}

function goToSearchPage() {
    const query = document.getElementById('searchInput').value;
    if (query) {
        window.location.href = `/shop/search?q=${encodeURIComponent(query)}`;
    } else {
        window.location.href = '/shop/search';
    }
}

// Close modal on ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeSearchModal();
    }
});
</script>

@include('partials.footer')

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    // Theme toggle functionality
    function toggleTheme() {
        const currentAppearance = localStorage.getItem('flux.appearance') || 'light';
        const newAppearance = currentAppearance === 'dark' ? 'light' : 'dark';
        
        localStorage.setItem('flux.appearance', newAppearance);
        
        if (typeof applyTheme === 'function') {
            applyTheme();
        } else {
            if (newAppearance === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
        
        updateThemeIcon();
    }

    function updateThemeIcon() {
        const appearance = localStorage.getItem('flux.appearance') || 'light';
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        
        if (appearance === 'dark') {
            darkIcon?.classList.remove('hidden');
            lightIcon?.classList.add('hidden');
        } else {
            darkIcon?.classList.add('hidden');
            lightIcon?.classList.remove('hidden');
        }
    }

    // Initial icon sync
    updateThemeIcon();
    document.addEventListener('livewire:navigated', updateThemeIcon);
</script>

@fluxScripts
</body>
</html>
