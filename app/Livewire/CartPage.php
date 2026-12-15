<?php

namespace App\Livewire;

use App\Models\CartItem;
use App\Services\CartService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;

/**
 * Guest and authenticated customer shopping cart page.
 */
#[Layout('layouts.store')]
#[Title('Keranjang Belanja')]
class CartPage extends Component
{
    public ?string $errorMessage = null;

    public function increment(int $cartItemId, CartService $cart): void
    {
        $this->errorMessage = null;
        $item = $cart->items()->firstWhere('id', $cartItemId);

        if (! $item) {
            return;
        }

        try {
            $cart->updateQuantity($cartItemId, $item->quantity + 1);
            $this->dispatch('cart-updated');
        } catch (RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function decrement(int $cartItemId, CartService $cart): void
    {
        $this->errorMessage = null;
        $item = $cart->items()->firstWhere('id', $cartItemId);

        if (! $item) {
            return;
        }

        $targetQty = $item->quantity - 1;
        if ($targetQty > 0 && $item->product && (! $item->product->is_active || $item->product->stock < 1)) {
            $this->errorMessage = 'Stok produk sudah habis, hapus item ini dari keranjang';

            return;
        }

        if ($targetQty > 0 && $item->product && $item->product->stock > 0) {
            $targetQty = min($targetQty, $item->product->stock);
        }

        try {
            $cart->updateQuantity($cartItemId, $targetQty);
            $this->dispatch('cart-updated');
        } catch (RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function removeItem(int $cartItemId, CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->remove($cartItemId);
        $this->dispatch('cart-updated');
    }

    public function removeUnavailableItems(CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->removeUnavailableItems();
        $this->dispatch('cart-updated');
    }

    public function adjustToStock(int $cartItemId, CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->adjustQuantityToStock($cartItemId);
        $this->dispatch('cart-updated');
    }

    public function syncStockQuantities(CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->syncQuantitiesToAvailableStock();
        $this->dispatch('cart-updated');
    }

    public function clearCart(CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->clear();
        $this->dispatch('cart-updated');
    }

    public function render(CartService $cart)
    {
        $items = $cart->items();
        $unavailableItems = $items->filter(fn (CartItem $item): bool => $item->isUnavailable());
        $insufficientItems = $items->filter(
            fn (CartItem $item): bool => $item->availabilityStatus() === CartItem::STATUS_INSUFFICIENT_STOCK
        );
        $availableItems = $items->filter(fn (CartItem $item): bool => ! $item->isUnavailable());
        $hasStockIssues = $unavailableItems->isNotEmpty() || $insufficientItems->isNotEmpty();

        $availableQty = (int) $availableItems->sum('quantity');
        $subtotal = (int) $availableItems->sum(
            fn (CartItem $item): int => ($item->product?->price ?? 0) * $item->quantity
        );
        $totalWeightGrams = (int) $availableItems->sum(
            fn (CartItem $item): int => ($item->product?->weight_grams ?? 0) * $item->quantity
        );

        return view('livewire.cart-page', [
            'items' => $items,
            'unavailableItems' => $unavailableItems,
            'insufficientItems' => $insufficientItems,
            'hasStockIssues' => $hasStockIssues,
            'availableQty' => $availableQty,
            'subtotal' => $subtotal,
            'totalWeightGrams' => $totalWeightGrams,
        ]);
    }
}
