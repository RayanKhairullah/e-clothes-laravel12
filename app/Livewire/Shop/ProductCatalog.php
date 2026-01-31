<?php

namespace App\Livewire\Shop;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $category = null;

    #[Url]
    public string $sort = 'newest';

    #[Url]
    public ?string $size = null;

    #[Url]
    public ?string $color = null;

    #[Url]
    public ?string $new = null;

    #[Url]
    public ?string $bestseller = null;

    #[Url]
    public ?string $sale = null;

    public ?int $minPrice = null;
    public ?int $maxPrice = null;

    public int $perPage = 12;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'sort', 'size', 'color', 'minPrice', 'maxPrice', 'new', 'bestseller', 'sale']);
        $this->resetPage();
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%")
                      ->orWhere('sku', 'like', "%{$this->search}%");
                });
            })
            ->when($this->category, fn($q) => $q->where('category_id', $this->category))
            ->when($this->size, function ($query) {
                $query->whereHas('variants', fn($q) => $q->where('size', $this->size));
            })
            ->when($this->color, function ($query) {
                $query->whereHas('variants', fn($q) => $q->where('color', $this->color));
            })
            ->when($this->minPrice, fn($q) => $q->where('price', '>=', $this->minPrice))
            ->when($this->maxPrice, fn($q) => $q->where('price', '<=', $this->maxPrice))
            ->when($this->new, function ($query) {
                // Show products created in the last 30 days
                $query->where('created_at', '>=', now()->subDays(30))
                      ->orderBy('created_at', 'desc');
            })
            ->when($this->bestseller, function ($query) {
                // Show products with high views (most popular)
                $query->where('views', '>', 0)
                      ->orderBy('views', 'desc');
            })
            ->when($this->sale, function ($query) {
                // Show products with lower prices (you can add a discount column later)
                $avgPrice = Product::where('is_active', true)->avg('price');
                $query->where('price', '<', $avgPrice)
                      ->orderBy('price', 'asc');
            })
            ->when(!$this->new && !$this->bestseller && !$this->sale, function ($query) {
                // Apply sorting only if no special filter is active
                match ($this->sort) {
                    'price_low' => $query->orderBy('price', 'asc'),
                    'price_high' => $query->orderBy('price', 'desc'),
                    'popular' => $query->orderBy('views', 'desc'),
                    'newest' => $query->latest(),
                    default => $query->latest(),
                };
            })
            ->paginate($this->perPage);

        $categories = Category::where('is_active', true)->withCount('products')->get();

        // Get available sizes and colors from variants
        $availableSizes = Product::query()
            ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
            ->where('products.is_active', true)
            ->distinct()
            ->pluck('product_variants.size')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $availableColors = Product::query()
            ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
            ->where('products.is_active', true)
            ->distinct()
            ->pluck('product_variants.color')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('livewire.shop.product-catalog', [
            'products' => $products,
            'categories' => $categories,
            'availableSizes' => $availableSizes,
            'availableColors' => $availableColors,
        ]);
    }
}
