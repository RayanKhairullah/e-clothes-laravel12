<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Categories extends Component
{
    use LivewireAlert, WithPagination;

    public string $search = '';
    public ?string $statusFilter = null;
    public ?int $categoryToDelete = null;
    public bool $showDeleteModal = false;

    // Create Category properties
    public string $name = '';
    public string $description = '';
    public bool $is_active = true;

    protected array $rules = [
        'name' => 'required|string|max:255|unique:categories,name',
        'description' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function mount(): void
    {
        $this->authorize('view categories');
    }

    public function updatingSearch(): void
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
        $this->statusFilter = null;
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create categories');
        $this->validate();

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->reset(['name', 'description', 'is_active']);
        $this->alert('success', 'Category created successfully');
    }

    public function confirmDelete(int $categoryId): void
    {
        $this->authorize('delete categories');
        $this->categoryToDelete = $categoryId;
        $this->showDeleteModal = true;
    }

    public function deleteCategory(): void
    {
        $this->authorize('delete categories');

        if ($this->categoryToDelete) {
            $category = Category::find($this->categoryToDelete);
            
            if ($category) {
                // Check if category has products
                if ($category->products()->count() > 0) {
                    $this->alert('error', 'Cannot delete category that has products');
                } else {
                    $category->delete();
                    $this->alert('success', 'Category deleted successfully');
                }
            }
        }

        $this->showDeleteModal = false;
        $this->categoryToDelete = null;
    }

    public function toggleStatus(int $categoryId): void
    {
        $this->authorize('update categories');

        $category = Category::find($categoryId);
        
        if ($category) {
            $category->is_active = !$category->is_active;
            $category->save();
            
            $status = $category->is_active ? 'activated' : 'deactivated';
            $this->alert('success', "Category {$status} successfully");
        }
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        $categories = Category::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('description', 'like', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter !== null, function ($q) {
                $q->where('is_active', $this->statusFilter === 'active');
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.categories', [
            'categories' => $categories,
        ]);
    }
}
