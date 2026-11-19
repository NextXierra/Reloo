<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Cart\Models\CartItem;
use App\Modules\Order\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'condition', // 'new', 'like_new', 'good', 'fair'
        'price',
        'original_price',
        'weight_grams',
        'stock',
        'description',
        'is_active',
        'vendor_id',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'weight_grams' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::lower(Str::random(5));
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order_index');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany([
            'is_primary' => 'max',
            'order_index' => 'min',
            'id' => 'min',
        ]);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function gradeMetaFor(?string $condition): array
    {
        $normalized = $condition !== null ? trim($condition) : '';

        return match ($normalized) {
            'new' => [
                'grade' => 'S',
                'score' => '10/10',
                'label' => 'Grade S · 10/10',
                'condition_label' => 'Baru',
                'dot' => '#15803D',
                'note' => 'BNIB, tag dan boks asli lengkap',
            ],
            'like_new' => [
                'grade' => 'A',
                'score' => '9.5/10',
                'label' => 'Grade A · 9.5/10',
                'condition_label' => 'Seperti baru',
                'dot' => '#5B21E6',
                'note' => 'Seperti baru, minim bekas pakai',
            ],
            'good' => [
                'grade' => 'B+',
                'score' => '8.7/10',
                'label' => 'Grade B+ · 8.7/10',
                'condition_label' => 'Bagus',
                'dot' => '#A16207',
                'note' => 'Bagus, patina pemakaian wajar',
            ],
            'fair' => [
                'grade' => 'B',
                'score' => '7.8/10',
                'label' => 'Grade B · 7.8/10',
                'condition_label' => 'Cukup',
                'dot' => '#7B7266',
                'note' => 'Cukup, tanda pakai terukur jelas',
            ],
            default => [
                'grade' => '-',
                'score' => '-',
                'label' => $normalized !== '' ? ucfirst(str_replace('_', ' ', $normalized)) : 'Terverifikasi',
                'condition_label' => $normalized !== '' ? ucfirst(str_replace('_', ' ', $normalized)) : 'Terverifikasi',
                'dot' => '#7B7266',
                'note' => 'Kondisi terverifikasi kurator',
            ],
        };
    }

    public function getGradeMetaAttribute(): array
    {
        return static::gradeMetaFor($this->condition);
    }

    public function getConditionBadgeAttribute(): array
    {
        $meta = $this->grade_meta;

        return [
            'label' => $meta['condition_label'],
            'grade_label' => $meta['label'],
            'grade' => $meta['grade'],
            'score' => $meta['score'],
            'dot' => $meta['dot'],
            'note' => $meta['note'],
            'color' => 'bg-[#FDFBF7] text-[#1F1B16] border-[#E6E0D6]',
        ];
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        return $this->original_price ? 'Rp ' . number_format($this->original_price, 0, ',', '.') : null;
    }
}
