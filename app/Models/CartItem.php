<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_OUT_OF_STOCK = 'out_of_stock';

    public const STATUS_UNAVAILABLE = 'unavailable';

    public const STATUS_INSUFFICIENT_STOCK = 'insufficient_stock';

    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function availabilityStatus(): string
    {
        if (! $this->product || ! $this->product->is_active) {
            return self::STATUS_UNAVAILABLE;
        }

        if ($this->product->stock < 1) {
            return self::STATUS_OUT_OF_STOCK;
        }

        if ($this->quantity > $this->product->stock) {
            return self::STATUS_INSUFFICIENT_STOCK;
        }

        return self::STATUS_AVAILABLE;
    }

    public function isAvailableForCheckout(): bool
    {
        return $this->availabilityStatus() === self::STATUS_AVAILABLE;
    }

    public function isOutOfStock(): bool
    {
        return $this->availabilityStatus() === self::STATUS_OUT_OF_STOCK;
    }

    public function isUnavailable(): bool
    {
        return in_array($this->availabilityStatus(), [self::STATUS_UNAVAILABLE, self::STATUS_OUT_OF_STOCK], true);
    }

    public function hasStockIssue(): bool
    {
        return ! $this->isAvailableForCheckout();
    }

    public function stockIssueMessage(): ?string
    {
        return match ($this->availabilityStatus()) {
            self::STATUS_UNAVAILABLE => 'Produk tidak tersedia',
            self::STATUS_OUT_OF_STOCK => 'Stok habis',
            self::STATUS_INSUFFICIENT_STOCK => "Stok tersisa {$this->product->stock} unit",
            default => null,
        };
    }
}
