<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ProductDetail extends Component
{
    use LivewireAlert;

    public Product $product;
    public ?string $selectedSize = null;
    public ?string $selectedColor = null;
    public ?ProductVariant $selectedVariant = null;
    public int $quantity = 1;
    public ?string $selectedImage = null;
    public bool $showSizeChart = false;

    public function mount(Product $product): void
    {
        $this->product->load(['category', 'variants']);
        $this->product->increment('views');
        $this->selectedImage = $this->product->image;

        // Auto-select first available variant
        $firstVariant = $this->product->variants()->where('stock', '>', 0)->first();
        if ($firstVariant) {
            $this->selectedSize = $firstVariant->size;
            $this->selectedColor = $firstVariant->color;
            $this->updateSelectedVariant();
        }
    }

    public function updatedSelectedSize(): void
    {
        $this->updateSelectedVariant();
    }

    public function updatedSelectedColor(): void
    {
        $this->updateSelectedVariant();
    }

    public function updateSelectedVariant(): void
    {
        if ($this->selectedSize && $this->selectedColor) {
            $this->selectedVariant = $this->product->variants()
                ->where('size', $this->selectedSize)
                ->where('color', $this->selectedColor)
                ->first();

            if (!$this->selectedVariant || $this->selectedVariant->stock <= 0) {
                $this->selectedVariant = null;
            }
        }
    }

    public function incrementQuantity(): void
    {
        if ($this->selectedVariant && $this->quantity < $this->selectedVariant->stock) {
            $this->quantity++;
        }
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart(): void
    {
        if (!$this->selectedVariant) {
            $this->alert('error', 'Please select size and color');
            return;
        }

        if ($this->selectedVariant->stock < $this->quantity) {
            $this->alert('error', 'Not enough stock available');
            return;
        }

        $cart = session()->get('cart', []);
        $cartKey = 'variant_' . $this->selectedVariant->id;

        if (isset($cart[$cartKey])) {
            $newQuantity = $cart[$cartKey]['quantity'] + $this->quantity;
            if ($newQuantity > $this->selectedVariant->stock) {
                $this->alert('error', 'Cannot add more than available stock');
                return;
            }
            $cart[$cartKey]['quantity'] = $newQuantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $this->product->id,
                'variant_id' => $this->selectedVariant->id,
                'product_name' => $this->product->name,
                'size' => $this->selectedVariant->size,
                'color' => $this->selectedVariant->color,
                'price' => $this->selectedVariant->final_price,
                'quantity' => $this->quantity,
                'image' => $this->product->image,
            ];
        }

        session()->put('cart', $cart);
        $this->dispatch('cart-updated');
        $this->alert('success', 'Added to cart!');
    }

    public function getAvailableSizesProperty(): array
    {
        return $this->product->variants()
            ->where('stock', '>', 0)
            ->distinct()
            ->pluck('size')
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    public function getAvailableColorsProperty(): array
    {
        $query = $this->product->variants()->where('stock', '>', 0);
        
        if ($this->selectedSize) {
            $query->where('size', $this->selectedSize);
        }

        return $query->distinct()
            ->pluck('color')
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    #[Layout('components.layouts.app')]
    public function render(): View
    {
        return view('livewire.shop.product-detail');
    }
}
