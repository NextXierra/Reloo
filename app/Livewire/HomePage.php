<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Public storefront landing page with hero, categories, and curated products.
 */
#[Layout('layouts.store')]
#[Title('Beranda')]
class HomePage extends Component
{
    public function render()
    {
        $categories = Category::query()
            ->with('media')
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $featuredProducts = Product::query()
            ->active()
            ->with(['category', 'media'])
            ->latest('id')
            ->take(8)
            ->get();

        return view('livewire.home-page', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
