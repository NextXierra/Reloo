<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use RuntimeException;

/**
 * Product detail page with interactive gallery, Grade Seal, and add-to-cart / buy-now actions.
 */
#[Layout('layouts.store')]
class ProductDetailPage extends Component
{
    public Product $product;

    public int $activeImageIndex = 0;

    public int $quantity = 1;

    public ?string $feedback = null;

    public ?string $errorMessage = null;

    public function mount(Product $product): void
    {
        if (! $product->is_active) {
            abort(404);
        }

        $this->product = $product->loadMissing(['category', 'media']);
    }

    public function selectImage(int $index): void
    {
        $gallery = $this->product->galleryUrls();
        if ($index >= 0 && $index < count($gallery)) {
            $this->activeImageIndex = $index;
        }
    }

    public function incrementQty(): void
    {
        $freshStock = (int) ($this->product->fresh()?->stock ?? $this->product->stock);

        if ($this->quantity < max(1, $freshStock)) {
            $this->quantity++;
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function refreshStock(): void
    {
        $fresh = $this->product->fresh();
        if (! $fresh) {
            return;
        }

        $this->product = $fresh->loadMissing(['category', 'media']);
        $this->quantity = $fresh->stock > 0
            ? min(max(1, $this->quantity), $fresh->stock)
            : 1;
    }

    public function addToCart(CartService $cart): void
    {
        $this->reset(['feedback', 'errorMessage']);

        $fresh = $this->product->fresh();
        if (! $fresh) {
            abort(404);
        }

        $this->product = $fresh->loadMissing(['category', 'media']);

        if (! $fresh->is_active) {
            $this->errorMessage = 'Produk sedang tidak tersedia';

            return;
        }

        if ($fresh->stock < 1) {
            $this->errorMessage = 'Stok produk sudah habis';
            $this->quantity = 1;

            return;
        }

        try {
            $qty = max(1, $this->quantity);
            $cart->add($fresh, $qty);
            $this->feedback = 'Produk ditambahkan ke keranjang belanja';
            $this->dispatch('cart-updated');
        } catch (RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
            $this->refreshStock();
        }
    }

    public function buyNow(CartService $cart): void
    {
        $this->reset(['feedback', 'errorMessage']);

        $fresh = $this->product->fresh();
        if (! $fresh) {
            abort(404);
        }

        $this->product = $fresh->loadMissing(['category', 'media']);

        if (! $fresh->is_active) {
            $this->errorMessage = 'Produk sedang tidak tersedia';

            return;
        }

        if ($fresh->stock < 1) {
            $this->errorMessage = 'Stok produk sudah habis';
            $this->quantity = 1;

            return;
        }

        try {
            $qty = max(1, $this->quantity);
            $cart->add($fresh, $qty);
            $this->dispatch('cart-updated');
            $this->redirectRoute('checkout', navigate: true);
        } catch (RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
            $this->refreshStock();
        }
    }

    public function render()
    {
        $relatedProducts = Product::query()
            ->active()
            ->with(['category', 'media'])
            ->where('category_id', $this->product->category_id)
            ->whereKeyNot($this->product->id)
            ->latest('id')
            ->take(4)
            ->get();

        return view('livewire.product-detail-page', [
            'gallery' => $this->product->galleryUrls(),
            'relatedProducts' => $relatedProducts,
        ])->title($this->product->name);
    }
}
