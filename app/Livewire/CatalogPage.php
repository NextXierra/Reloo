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
#[Title('Katalog Belanja')]
class CatalogPage extends Component
{
    use WithPagination;

    #[Url(as: 'search', except: '')]
    public string $search = '';

    #[Url(as: 'category', except: '')]
    public string $category = '';

    #[Url(as: 'condition', except: '')]
    public string $condition = '';

    #[Url(as: 'min_price', except: '')]
    public string $minPrice = '';

    #[Url(as: 'max_price', except: '')]
    public string $maxPrice = '';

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

    public function applyFilters(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'condition', 'minPrice', 'maxPrice']);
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

        $min = is_numeric(trim($this->minPrice)) ? (int) trim($this->minPrice) : null;
        if ($min !== null && $min > 0) {
            $query->where('price', '>=', $min);
        }

        $max = is_numeric(trim($this->maxPrice)) ? (int) trim($this->maxPrice) : null;
        if ($max !== null && $max > 0) {
            $query->where('price', '<=', $max);
        }

        match ($this->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest('id'),
        };

        $categories = Category::query()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);

        return view('livewire.catalog-page', [
            'products' => $query->paginate(12),
            'categories' => $categories,
            'activeCategory' => $this->category !== '' ? $categories->firstWhere('slug', $this->category) : null,
            'hasActiveFilters' => $this->search !== ''
                || $this->category !== ''
                || $this->condition !== ''
                || trim($this->minPrice) !== ''
                || trim($this->maxPrice) !== ''
                || $this->sort !== 'newest',
        ]);
    }
}
