<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Home extends Component
{
    #[Layout('components.layouts.app')]
    public function render(): View
    {
        // Featured products (newest or best-selling)
        $featuredProducts = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->latest()
            ->limit(8)
            ->get();

        // Categories
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();

        // New arrivals
        $newArrivals = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->latest()
            ->limit(4)
            ->get();

        // Best sellers (mocked by views or featured for demo)
        $bestSellers = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->orderBy('views', 'desc')
            ->limit(4)
            ->get();

        return view('livewire.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'newArrivals' => $newArrivals,
            'bestSellers' => $bestSellers,
        ]);
    }
}
