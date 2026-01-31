<div>
    <x-page-heading>
        <x-slot name="title">Products</x-slot>
        <x-slot name="subtitle">Manage your product catalog</x-slot>
        <x-slot name="buttons">
            @can('create products')
                <flux:button :href="route('admin.products.create')" wire:navigate icon="plus">
                    Add Product
                </flux:button>
            @endcan
        </x-slot>
    </x-page-heading>

    <div class="space-y-6">
        <!-- Filters -->
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <flux:input 
                    wire:model.live="search" 
                    placeholder="Search products..."
                    label="Search" />
                
                <flux:select wire:model.live="categoryFilter" label="Category">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </flux:select>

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

        <!-- Products Table -->
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <x-table>
                <x-slot name="head">
                    <x-table.heading>Product</x-table.heading>
                    <x-table.heading>Category</x-table.heading>
                    <x-table.heading>Price</x-table.heading>
                    <x-table.heading>Stock</x-table.heading>
                    <x-table.heading>Variants</x-table.heading>
                    <x-table.heading>Status</x-table.heading>
                    <x-table.heading>Actions</x-table.heading>
                </x-slot>

                <x-slot name="body">
                    @forelse($products as $product)
                        <x-table.row wire:key="product-{{ $product->id }}">
                            <x-table.cell>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                                </div>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="text-sm">{{ $product->category->name }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="text-sm {{ $product->stock <= 10 ? 'text-red-600' : '' }}">
                                    {{ $product->stock }}
                                </span>
                            </x-table.cell>
                            <x-table.cell>
                                <span class="text-sm">{{ $product->variants->count() }}</span>
                            </x-table.cell>
                            <x-table.cell>
                                <flux:badge :color="$product->is_active ? 'green' : 'gray'">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </flux:badge>
                            </x-table.cell>
                            <x-table.cell>
                                <div class="flex gap-2">
                                    @can('update products')
                                        <flux:button 
                                            :href="route('admin.products.edit', $product)" 
                                            wire:navigate
                                            size="sm" 
                                            variant="ghost">
                                            Edit
                                        </flux:button>
                                        <flux:button 
                                            wire:click="toggleStatus({{ $product->id }})" 
                                            size="sm" 
                                            variant="ghost">
                                            {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                                        </flux:button>
                                    @endcan
                                    @can('delete products')
                                        <flux:button 
                                            wire:click="confirmDelete({{ $product->id }})" 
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
                            <x-table.cell colspan="7" class="text-center">
                                <p class="py-8 text-gray-500">No products found</p>
                            </x-table.cell>
                        </x-table.row>
                    @endforelse
                </x-slot>
            </x-table>

            @if($products->hasPages())
                <div class="border-t border-gray-200 p-4 dark:border-gray-700">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <flux:modal wire:model="showDeleteModal" class="space-y-6">
        <div>
            <flux:heading size="lg">Delete Product</flux:heading>
            <flux:subheading>Are you sure you want to delete this product? This action cannot be undone.</flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:button wire:click="deleteProduct" variant="danger">
                Delete
            </flux:button>
            <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">
                Cancel
            </flux:button>
        </div>
    </flux:modal>
</div>
