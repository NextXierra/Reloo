<?php

namespace App\Models;

use App\Enums\ProductCondition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'condition',
        'price',
        'original_price',
        'weight_grams',
        'stock',
        'description',
        'is_active',
        'fallback_image_urls',
    ];

    protected function casts(): array
    {
        return [
            'condition' => ProductCondition::class,
            'price' => 'integer',
            'original_price' => 'integer',
            'weight_grams' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'fallback_image_urls' => 'array',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function primaryImageUrl(): ?string
    {
        $mediaUrl = $this->getFirstMediaUrl('images');

        if ($mediaUrl !== '') {
            return $mediaUrl;
        }

        return $this->fallback_image_urls[0] ?? null;
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        $mediaUrls = $this->getMedia('images')
            ->map(fn ($media) => $media->getUrl())
            ->values()
            ->all();

        if ($mediaUrls !== []) {
            return $mediaUrls;
        }

        return array_values($this->fallback_image_urls ?? []);
    }

    public function savingsPercent(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function formattedOriginalPrice(): ?string
    {
        return $this->original_price
            ? 'Rp '.number_format($this->original_price, 0, ',', '.')
            : null;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
