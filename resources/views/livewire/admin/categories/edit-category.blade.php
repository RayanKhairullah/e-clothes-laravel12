<div>
    <x-page-heading>
        <x-slot name="title">Edit Category</x-slot>
        <x-slot name="subtitle">Update category details: {{ $category->name }}</x-slot>
        <x-slot name="buttons">
            <flux:button :href="route('admin.categories.index')" wire:navigate variant="ghost" icon="arrow-left">
                Back to Categories
            </flux:button>
        </x-slot>
    </x-page-heading>

    <div class="mx-auto max-w-2xl">
        <form wire:submit="save" class="space-y-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <flux:input 
                wire:model="name" 
                label="Category Name" 
                required />

            <flux:textarea 
                wire:model="description" 
                label="Description" />

            <flux:switch 
                wire:model="is_active" 
                label="Active Status" 
                description="Determine if this category is visible in the shop" />

            <div class="flex justify-end gap-2 border-t border-gray-200 pt-6 dark:border-gray-700">
                <flux:button :href="route('admin.categories.index')" wire:navigate variant="ghost">
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary">
                    Update Category
                </flux:button>
            </div>
        </form>
    </div>
</div>
