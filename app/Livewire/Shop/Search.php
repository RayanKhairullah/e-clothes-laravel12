<?php

namespace App\Livewire\Shop;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Search extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public ?string $category = null;

    #[Url]
    public ?string $size = null;

    #[Url]
    public ?string $price = null;

    #[Url]
    public string $sort = 'relevance';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSize(): void
    {
        $this->resetPage();
    }

    public function updatingPrice(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->category = null;
        $this->size = null;
        $this->price = null;
        $this->resetPage();
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        $query = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true);

        // Search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('sku', 'like', '%'.$this->search.'%');
            });
        }

        // Category filter
        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        // Size filter
        if ($this->size) {
            $query->whereHas('variants', function ($q) {
                $q->where('size', $this->size);
            });
        }

        // Price filter
        if ($this->price) {
            match ($this->price) {
                'under-100k' => $query->where('price', '<', 100000),
                '100k-250k' => $query->whereBetween('price', [100000, 250000]),
                '250k-500k' => $query->whereBetween('price', [250000, 500000]),
                'over-500k' => $query->where('price', '>', 500000),
                default => null,
            };
        }

        // Sorting
        match ($this->sort) {
            'price-asc' => $query->orderBy('price', 'asc'),
            'price-desc' => $query->orderBy('price', 'desc'),
            'name-asc' => $query->orderBy('name', 'asc'),
            'name-desc' => $query->orderBy('name', 'desc'),
            'newest' => $query->latest(),
            default => $query->latest(), // relevance default to newest
        };

        $products = $query->paginate(12);

        $categories = Category::where('is_active', true)->get();

        return view('livewire.shop.search', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
