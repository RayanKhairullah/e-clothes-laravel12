<div>
    <x-page-heading>
        <x-slot name="title">Categories</x-slot>
        <x-slot name="subtitle">Manage and create product categories</x-slot>
    </x-page-heading>

    <div class="space-y-6">
        <!-- Create Category Section -->
        @can('create categories')
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Create New Category</h2>
                <form wire:submit="create" class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-start">
                    <div class="md:col-span-1">
                        <flux:input wire:model="name" label="Name" placeholder="Category name" required />
                    </div>
                    <div class="md:col-span-1">
                        <flux:input wire:model="description" label="Description" placeholder="Description (optional)" />
                    </div>
                    <div class="md:col-span-1 py-1">
                        <flux:switch wire:model="is_active" label="Active"  />
                    </div>
                    <div class="flex items-end h-full"> 
                        <flux:button type="submit" variant="primary" class="w-full">
                            Create Category
                        </flux:button>
                    </div>
                </form>
            </div>
        @endcan
        <!-- Filters -->
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <flux:input 
                    wire:model.live="search" 
                    placeholder="Search categories..."
                    label="Search" />
                
                <flux:select wire:model.live="statusFilter" label="Status">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </flux:select>

                <div class="flex items-end">
                    <flux:button wire:click="resetFilters" variant="ghost" class="w-full">
                        Reset Filters
                    </flux:button>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <x-table>
                <x-slot name="head">
                    <x-table.heading>Name</x-table.heading>
                    <x-table.heading>Description</x-table.heading>
                    <x-table.heading>Products count</x-table.heading>
                    <x-table.heading>Status</x-table.heading>
                    <x-table.heading>Actions</x-table.heading>
                </x-slot>

                <x-slot name="body">
                    @forelse($categories as $category)
                        <x-table.row wire:key="category-{{ $category->id }}">
                            <x-table.cell>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $category->name }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="text-sm text-gray-500">{{ Str::limit($category->description, 50) ?: '-' }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="text-sm">{{ $category->products_count ?? $category->products()->count() }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <flux:badge :color="$category->is_active ? 'green' : 'gray'">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </flux:badge>
                            </x-table.cell>
                            <x-table.cell>
                                <div class="flex gap-2">
                                    @can('update categories')
                                        <flux:button 
                                            :href="route('admin.categories.edit', $category)" 
                                            wire:navigate
                                            size="sm" 
                                            variant="ghost">
                                            Edit
                                        </flux:button>
                                        <flux:button 
                                            wire:click="toggleStatus({{ $category->id }})" 
                                            size="sm" 
                                            variant="ghost">
                                            {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                        </flux:button>
                                    @endcan
                                    @can('delete categories')
                                        <flux:button 
                                            wire:click="confirmDelete({{ $category->id }})" 
                                            size="sm" 
                                            variant="danger">
                                            Delete
                                        </flux:button>
                                    @endcan
                                </div>
                            </x-table.cell>
                        </x-table.row>
                    @empty
                        <x-table.row>
                            <x-table.cell colspan="5" class="text-center">
                                <p class="py-8 text-gray-500">No categories found</p>
                            </x-table.cell>
                        </x-table.row>
                    @endforelse
                </x-slot>
            </x-table>

            @if($categories->hasPages())
                <div class="border-t border-gray-200 p-4 dark:border-gray-700">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <flux:modal wire:model="showDeleteModal" class="space-y-6">
        <div>
            <flux:heading size="lg">Delete Category</flux:heading>
            <flux:subheading>Are you sure you want to delete this category? This action cannot be undone.</flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:button wire:click="deleteCategory" variant="danger">
                Delete
            </flux:button>
            <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">
                Cancel
            </flux:button>
        </div>
    </flux:modal>
</div>
