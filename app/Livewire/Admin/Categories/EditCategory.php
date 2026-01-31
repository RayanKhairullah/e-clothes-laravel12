<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditCategory extends Component
{
    use LivewireAlert;

    public Category $category;
    public string $name = '';
    public string $description = '';
    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name,' . $this->category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function mount(Category $category): void
    {
        $this->authorize('update categories');
        
        $this->category = $category;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->is_active = $category->is_active;
    }

    public function save(): void
    {
        $this->validate();

        $this->category->update([
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->flash('success', 'Category updated successfully', [], route('admin.categories.index'));
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        return view('livewire.admin.categories.edit-category');
    }
}
