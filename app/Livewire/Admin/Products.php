<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Products extends Component
{
    use LivewireAlert, WithPagination;

    public string $search = '';
    public ?int $categoryFilter = null;
    public ?string $statusFilter = null;
    public ?int $productToDelete = null;
    public bool $showDeleteModal = false;

    public function mount(): void
    {
        $this->authorize('view products');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = null;
        $this->statusFilter = null;
        $this->resetPage();
    }

    public function confirmDelete(int $productId): void
    {
        $this->authorize('delete products');
        $this->productToDelete = $productId;
        $this->showDeleteModal = true;
    }

    public function deleteProduct(): void
    {
        $this->authorize('delete products');

        if ($this->productToDelete) {
            $product = Product::find($this->productToDelete);
            
            if ($product) {
                $product->delete();
                $this->alert('success', 'Product deleted successfully');
            }
        }

        $this->showDeleteModal = false;
        $this->productToDelete = null;
    }

    public function toggleStatus(int $productId): void
    {
        $this->authorize('update products');

        $product = Product::find($productId);
        
        if ($product) {
            $product->is_active = !$product->is_active;
            $product->save();
            
            $status = $product->is_active ? 'activated' : 'deactivated';
            $this->alert('success', "Product {$status} successfully");
        }
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('sku', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->categoryFilter, fn($q) => $q->where('category_id', $this->categoryFilter))
            ->when($this->statusFilter !== null, function ($q) {
                $q->where('is_active', $this->statusFilter === 'active');
            })
            ->latest()
            ->paginate(15);

        $categories = Category::where('is_active', true)->get();

        return view('livewire.admin.products', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
