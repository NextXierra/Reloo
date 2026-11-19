<?php

namespace App\Modules\Order\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_gateway', // midtrans, manual_transfer
        'payment_type',
        'transaction_id',
        'payment_status', // pending, waiting_verification, paid, expired, failed
        'payment_proof',
        'snap_token',
        'paid_at',
        'gateway_payload',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function paymentStatusDotFor(?string $paymentStatus): array
    {
        $normalized = $paymentStatus !== null ? trim($paymentStatus) : '';

        return match ($normalized) {
            'pending' => [
                'label' => 'Belum dibayar',
                'dot' => '#B45309',
                'text_color' => '#92400E',
                'text' => '#92400E',
                'bg_color' => '#FFFBEB',
                'border_color' => '#FDE68A',
                'color' => 'bg-[#FFFBEB] text-[#92400E] border-[#FDE68A]',
            ],
            'waiting_verification' => [
                'label' => 'Menunggu verifikasi',
                'dot' => '#5B21E6',
                'text_color' => '#4C1D95',
                'text' => '#4C1D95',
                'bg_color' => '#F1ECFE',
                'border_color' => '#DDD6FE',
                'color' => 'bg-[#F1ECFE] text-[#4C1D95] border-[#DDD6FE]',
            ],
            'paid' => [
                'label' => 'Lunas',
                'dot' => '#16A34A',
                'text_color' => '#15803D',
                'text' => '#15803D',
                'bg_color' => '#ECFDF3',
                'border_color' => '#BBF7D0',
                'color' => 'bg-[#ECFDF3] text-[#15803D] border-[#BBF7D0]',
            ],
            'expired' => [
                'label' => 'Kedaluwarsa',
                'dot' => '#DC2626',
                'text_color' => '#B91C1C',
                'text' => '#B91C1C',
                'bg_color' => '#FEF2F2',
                'border_color' => '#FECACA',
                'color' => 'bg-[#FEF2F2] text-[#B91C1C] border-[#FECACA]',
            ],
            'failed' => [
                'label' => 'Gagal',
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

    public function getPaymentStatusDotAttribute(): array
    {
        return static::paymentStatusDotFor($this->payment_status);
    }

    public function getPaymentStatusBadgeAttribute(): array
    {
        return $this->payment_status_dot;
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (!$this->payment_proof) {
            return null;
        }

        if (str_starts_with($this->payment_proof, 'http://') || str_starts_with($this->payment_proof, 'https://')) {
            return $this->payment_proof;
        }

        $trimmed = ltrim($this->payment_proof, '/');
        if (str_starts_with($trimmed, 'images/')) {
            return asset($trimmed);
        }

        return asset('storage/' . $trimmed);
    }
}
