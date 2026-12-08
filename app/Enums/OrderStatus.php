<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case PendingPayment = 'pending_payment';
    case Paid = 'paid';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu pembayaran',
            self::Paid => 'Sudah dibayar',
            self::Processing => 'Diproses',
            self::Shipped => 'Dalam pengiriman',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PendingPayment => 'warning',
            self::Paid, self::Completed => 'success',
            self::Processing => 'gray',
            self::Shipped => 'primary',
            self::Cancelled => 'danger',
        };
    }

    public function dotHex(): string
    {
        return match ($this) {
            self::PendingPayment => '#B45309',
            self::Paid, self::Completed => '#16A34A',
            self::Processing => '#525252',
            self::Shipped => '#5B21E6',
            self::Cancelled => '#DC2626',
        };
    }

    public function textHex(): string
    {
        return match ($this) {
            self::PendingPayment => '#92400E',
            self::Paid, self::Completed => '#15803D',
            self::Processing => '#525252',
            self::Shipped => '#4C1D95',
            self::Cancelled => '#B91C1C',
        };
    }

    public function bgHex(): string
    {
        return match ($this) {
            self::PendingPayment => '#FFFBEB',
            self::Paid, self::Completed => '#ECFDF3',
            self::Processing => '#F4F4F5',
            self::Shipped => '#F1ECFE',
            self::Cancelled => '#FEF2F2',
        };
    }

    public function borderHex(): string
    {
        return match ($this) {
            self::PendingPayment => '#FDE68A',
            self::Paid, self::Completed => '#BBF7D0',
            self::Processing => '#E5E5E7',
            self::Shipped => '#DDD6FE',
            self::Cancelled => '#FECACA',
        };
    }

    /**
     * @return array{label: string, dot: string, text_color: string, bg_color: string, border_color: string}
     */
    public function statusMeta(): array
    {
        return [
            'label' => $this->getLabel(),
            'dot' => $this->dotHex(),
            'text_color' => $this->textHex(),
            'bg_color' => $this->bgHex(),
            'border_color' => $this->borderHex(),
        ];
    }
}
