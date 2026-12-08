<?php

namespace App\Livewire;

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

        $cart->updateQuantity($cartItemId, $item->quantity - 1);
        $this->dispatch('cart-updated');
    }

    public function removeItem(int $cartItemId, CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->remove($cartItemId);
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

        return view('livewire.cart-page', [
            'items' => $items,
            'subtotal' => $cart->subtotal(),
            'totalWeightGrams' => $cart->totalWeightGrams(),
        ]);
    }
}
