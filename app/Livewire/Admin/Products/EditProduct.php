<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class EditProduct extends Component
{
    use LivewireAlert;

    public Product $product;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string')]
    public string $sku = '';

    #[Validate('required|integer|exists:categories,id')]
    public int $category_id = 0;

    #[Validate('nullable|string')]
    public string $description = '';

    #[Validate('required|numeric|min:0')]
    public float $price = 0;

    #[Validate('required|integer|min:0')]
    public int $stock = 0;

    #[Validate('nullable|numeric|min:0')]
    public ?float $weight = null;

    #[Validate('boolean')]
    public bool $is_active = true;

    public array $variants = [];
    public array $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    public array $colors = ['Black', 'White', 'Red', 'Blue', 'Green', 'Yellow', 'Gray', 'Navy', 'Brown'];

    public function mount(Product $product): void
    {
        $this->authorize('update products');

        $this->product = $product;
        $this->name = $product->name;
        $this->sku = $product->sku;
        $this->category_id = $product->category_id;
        $this->description = $product->description ?? '';
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->weight = $product->weight;
        $this->is_active = $product->is_active;

        // Load existing variants
        foreach ($product->variants as $variant) {
            $this->variants[] = [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'price' => $variant->price,
                'stock' => $variant->stock,
            ];
        }
    }

    public function addVariant(): void
    {
        $this->variants[] = [
            'id' => null,
            'size' => '',
            'color' => '',
            'sku' => '',
            'barcode' => '',
            'price' => $this->price,
            'stock' => 0,
        ];
    }

    public function removeVariant(int $index): void
    {
        if (isset($this->variants[$index]['id'])) {
            // Mark for deletion
            $variant = ProductVariant::find($this->variants[$index]['id']);
            if ($variant) {
                $variant->delete();
            }
        }
        
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function generateVariantSKU(int $index): void
    {
        if (isset($this->variants[$index])) {
            $size = $this->variants[$index]['size'] ?? '';
            $color = $this->variants[$index]['color'] ?? '';
            $this->variants[$index]['sku'] = $this->sku . '-' . strtoupper(substr($size, 0, 1)) . strtoupper(substr($color, 0, 3));
        }
    }

    public function generateVariantBarcode(int $index): void
    {
        if (isset($this->variants[$index])) {
            $this->variants[$index]['barcode'] = '2' . str_pad(rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
        }
    }

    public function save(): void
    {
        $this->authorize('update products');

        $this->validate();

        DB::beginTransaction();
        try {
            $this->product->update([
                'name' => $this->name,
                'sku' => $this->sku,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'price' => $this->price,
                'stock' => empty($this->variants) ? $this->stock : 0,
                'weight' => $this->weight,
                'is_active' => $this->is_active,
            ]);

            // Update or create variants
            foreach ($this->variants as $variantData) {
                if ($variantData['id']) {
                    // Update existing variant
                    $variant = ProductVariant::find($variantData['id']);
                    if ($variant) {
                        $variant->update([
                            'size' => $variantData['size'],
                            'color' => $variantData['color'],
                            'sku' => $variantData['sku'],
                            'barcode' => $variantData['barcode'],
                            'price' => $variantData['price'],
                            'stock' => $variantData['stock'],
                        ]);
                    }
                } else {
                    // Create new variant
                    ProductVariant::create([
                        'product_id' => $this->product->id,
                        'size' => $variantData['size'],
                        'color' => $variantData['color'],
                        'sku' => $variantData['sku'],
                        'barcode' => $variantData['barcode'],
                        'price' => $variantData['price'],
                        'stock' => $variantData['stock'],
                    ]);
                }
            }

            DB::commit();

            $this->alert('success', 'Product updated successfully');
            $this->redirect(route('admin.products.index'), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->alert('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('livewire.admin.products.edit-product', [
            'categories' => $categories,
        ]);
    }
}
