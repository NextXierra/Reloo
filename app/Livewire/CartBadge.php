<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Reactive header cart count badge.
 */
class CartBadge extends Component
{
    public int $count = 0;

    public int $issueCount = 0;

    public function mount(CartService $cart): void
    {
        $this->count = $cart->count();
        $this->issueCount = $cart->issueCount();
    }

    #[On('cart-updated')]
    public function refreshCount(CartService $cart): void
    {
        $this->count = $cart->count();
        $this->issueCount = $cart->issueCount();
    }

    public function render()
    {
        return view('livewire.cart-badge');
    }
}
