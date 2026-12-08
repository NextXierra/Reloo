<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'fallback_image_url',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function coverUrl(): ?string
    {
        return $this->getFirstMediaUrl('cover') ?: $this->fallback_image_url;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
