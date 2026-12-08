<?php

namespace App\Livewire;

use App\Enums\ProductCondition;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Searchable, filterable, sortable product catalog page.
 */
#[Layout('layouts.store')]
#[Title('Katalog')]
class CatalogPage extends Component
{
    use WithPagination;

    #[Url(as: 'search', except: '')]
    public string $search = '';

    #[Url(as: 'category', except: '')]
    public string $category = '';

    #[Url(as: 'condition', except: '')]
    public string $condition = '';

    #[Url(as: 'sort', except: 'newest')]
    public string $sort = 'newest';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedCondition(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'condition']);
        $this->sort = 'newest';
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::query()
            ->active()
            ->with(['category', 'media']);

        if (trim($this->search) !== '') {
            $term = '%'.mb_strtolower(trim($this->search)).'%';
            $query->where(function ($sub) use ($term): void {
                $sub->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(sku) LIKE ?', [$term]);
            });
        }

        if ($this->category !== '') {
            $query->whereHas('category', fn ($cat) => $cat->where('slug', $this->category));
        }

        if ($this->condition !== '' && ProductCondition::tryFrom($this->condition) !== null) {
            $query->where('condition', $this->condition);
        }

        match ($this->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest('id'),
        };

        return view('livewire.catalog-page', [
            'products' => $query->paginate(12),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'conditions' => ProductCondition::cases(),
        ]);
    }
}
