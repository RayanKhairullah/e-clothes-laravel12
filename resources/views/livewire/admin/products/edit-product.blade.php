<div>
    <x-page-heading>
        <x-slot name="title">Edit Product</x-slot>
        <x-slot name="subtitle">Update product information</x-slot>
    </x-page-heading>

    <form wire:submit="save" class="space-y-6">
        <!-- Basic Information -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
            
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <flux:input wire:model="name" label="Product Name" required />
                <flux:input wire:model="sku" label="SKU" required />

                <flux:select wire:model="category_id" label="Category" required>
                    <option value="0">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </flux:select>

                <flux:input wire:model.number="price" type="number" step="0.01" label="Price (Rp)" required />
                
                @if(empty($variants))
                    <flux:input wire:model.number="stock" type="number" label="Stock" required />
                @endif

                <flux:input wire:model.number="weight" type="number" step="0.01" label="Weight (kg)" />

                <div class="flex items-center">
                    <flux:checkbox wire:model.boolean="is_active" label="Active" />
                </div>
            </div>

            <div class="mt-4">
                <flux:textarea wire:model="description" label="Description" rows="3" />
            </div>
        </div>

        <!-- Variants -->
        @if(!empty($variants) || $product->variants->count() > 0)
            <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Product Variants</h2>
                    <flux:button wire:click.prevent="addVariant" size="sm" icon="plus">
                        Add Variant
                    </flux:button>
                </div>

                <div class="space-y-4">
                    @foreach($variants as $index => $variant)
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="mb-2 flex items-center justify-between">
                                <h3 class="font-medium text-gray-900 dark:text-white">
                                    Variant {{ $index + 1 }}
                                    @if($variant['id'])
                                        <span class="text-xs text-gray-500">(ID: {{ $variant['id'] }})</span>
                                    @endif
                                </h3>
                                <flux:button wire:click.prevent="removeVariant({{ $index }})" size="sm" variant="danger">
                                    Remove
                                </flux:button>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <flux:select wire:model="variants.{{ $index }}.size" label="Size">
                                    <option value="">Select Size</option>
                                    @foreach($sizes as $size)
                                        <option value="{{ $size }}">{{ $size }}</option>
                                    @endforeach
                                </flux:select>

                                <flux:select wire:model="variants.{{ $index }}.color" label="Color">
                                    <option value="">Select Color</option>
                                    @foreach($colors as $color)
                                        <option value="{{ $color }}">{{ $color }}</option>
                                    @endforeach
                                </flux:select>

                                <div>
                                    <flux:input wire:model="variants.{{ $index }}.sku" label="SKU" />
                                    <flux:button wire:click.prevent="generateVariantSKU({{ $index }})" size="sm" variant="ghost" class="mt-1">
                                        Generate
                                    </flux:button>
                                </div>

                                <div>
                                    <flux:input wire:model="variants.{{ $index }}.barcode" label="Barcode" />
                                    <flux:button wire:click.prevent="generateVariantBarcode({{ $index }})" size="sm" variant="ghost" class="mt-1">
                                        Generate
                                    </flux:button>
                                </div>

                                <flux:input wire:model.number="variants.{{ $index }}.price" type="number" step="0.01" label="Price (Rp)" />
                                <flux:input wire:model.number="variants.{{ $index }}.stock" type="number" label="Stock" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">
                Update Product
            </flux:button>
            <flux:button :href="route('admin.products.index')" wire:navigate variant="ghost">
                Cancel
            </flux:button>
        </div>
    </form>
</div>
