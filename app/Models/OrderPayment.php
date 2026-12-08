<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OrderPayment extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'order_id',
        'gateway',
        'payment_method',
        'transaction_id',
        'status',
        'amount',
        'proof_fallback_url',
        'paid_at',
        'expires_at',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('proof')->singleFile();
    }

    public function proofUrl(): ?string
    {
        return $this->getFirstMediaUrl('proof') ?: $this->proof_fallback_url;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
