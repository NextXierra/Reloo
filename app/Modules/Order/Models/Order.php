<?php

namespace App\Modules\Order\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'status', // pending_payment, paid, processing, shipped, completed, cancelled
        'items_total',
        'shipping_cost',
        'grand_total',
        'customer_note',
        'shipping_address',
        'vendor_id',
    ];

    protected $casts = [
        'items_total' => 'float',
        'shipping_cost' => 'float',
        'grand_total' => 'float',
        'shipping_address' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(OrderShipment::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(OrderPayment::class);
    }

    public static function statusDotFor(?string $status): array
    {
        $normalized = $status !== null ? trim($status) : '';

        return match ($normalized) {
            'pending_payment' => [
                'label' => 'Menunggu pembayaran',
                'dot' => '#B45309',
                'text_color' => '#92400E',
                'text' => '#92400E',
                'bg_color' => '#FFFBEB',
                'border_color' => '#FDE68A',
                'color' => 'bg-[#FFFBEB] text-[#92400E] border-[#FDE68A]',
            ],
            'paid' => [
                'label' => 'Sudah dibayar',
                'dot' => '#16A34A',
                'text_color' => '#15803D',
                'text' => '#15803D',
                'bg_color' => '#ECFDF3',
                'border_color' => '#BBF7D0',
                'color' => 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]',
            ],
            'processing' => [
                'label' => 'Diproses',
                'dot' => '#525252',
                'text_color' => '#525252',
                'text' => '#525252',
                'bg_color' => '#F4F4F5',
                'border_color' => '#E5E5E7',
                'color' => 'bg-[#F4F4F5] text-[#525252] border-[#E5E5E7]',
            ],
            'shipped' => [
                'label' => 'Dalam pengiriman',
                'dot' => '#5B21E6',
                'text_color' => '#4C1D95',
                'text' => '#4C1D95',
                'bg_color' => '#F1ECFE',
                'border_color' => '#DDD6FE',
                'color' => 'bg-[#F1ECFE] text-[#4C1D95] border-[#DDD6FE]',
            ],
            'completed' => [
                'label' => 'Selesai',
                'dot' => '#16A34A',
                'text_color' => '#15803D',
                'text' => '#15803D',
                'bg_color' => '#ECFDF3',
                'border_color' => '#BBF7D0',
                'color' => 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'dot' => '#DC2626',
                'text_color' => '#B91C1C',
                'text' => '#B91C1C',
                'bg_color' => '#FEF2F2',
                'border_color' => '#FECACA',
                'color' => 'bg-[#FEF2F2] text-[#B91C1C] border-[#FECACA]',
            ],
            default => [
                'label' => $normalized !== '' ? ucfirst(str_replace('_', ' ', $normalized)) : '-',
                'dot' => '#737373',
                'text_color' => '#525252',
                'text' => '#525252',
                'bg_color' => '#F4F4F5',
                'border_color' => '#E5E5E7',
                'color' => 'bg-[#F4F4F5] text-[#525252] border-[#E5E5E7]',
            ],
        };
    }

    public function getStatusDotAttribute(): array
    {
        return static::statusDotFor($this->status);
    }

    public function getStatusBadgeAttribute(): array
    {
        return $this->status_dot;
    }

    public function getFormattedGrandTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }
}
