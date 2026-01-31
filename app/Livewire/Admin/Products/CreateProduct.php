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

class CreateProduct extends Component
{
    use LivewireAlert;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|unique:products,sku')]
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

    #[Validate('boolean')]
    public bool $has_variants = false;

    // Variants
    public array $variants = [];
    public array $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    public array $colors = ['Black', 'White', 'Red', 'Blue', 'Green', 'Yellow', 'Gray', 'Navy', 'Brown'];

    public function mount(): void
    {
        $this->authorize('create products');
    }

    public function addVariant(): void
    {
        $this->variants[] = [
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
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function generateSKU(): void
    {
        $this->sku = 'PRD-' . strtoupper(uniqid());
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
        $this->authorize('create products');

        $this->validate();

        if ($this->has_variants && empty($this->variants)) {
            $this->alert('error', 'Please add at least one variant');
            return;
        }

        DB::beginTransaction();
        try {
            $product = Product::create([
                'name' => $this->name,
                'sku' => $this->sku,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'price' => $this->price,
                'stock' => $this->has_variants ? 0 : $this->stock,
                'weight' => $this->weight,
                'is_active' => $this->is_active,
            ]);

            if ($this->has_variants) {
                foreach ($this->variants as $variant) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $variant['size'],
                        'color' => $variant['color'],
                        'sku' => $variant['sku'],
                        'barcode' => $variant['barcode'],
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                    ]);
                }
            }

            DB::commit();

            $this->alert('success', 'Product created successfully');
            $this->redirect(route('admin.products.index'), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->alert('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('livewire.admin.products.create-product', [
            'categories' => $categories,
        ]);
    }
}
