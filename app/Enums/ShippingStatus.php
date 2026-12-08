<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ShippingStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Packing = 'packing';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu pengemasan',
            self::Packing => 'Sedang dikemas',
            self::PickedUp => 'Dijemput kurir',
            self::InTransit => 'Dalam perjalanan',
            self::OutForDelivery => 'Diantar ke alamat',
            self::Delivered => 'Terkirim',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending, self::Packing => 'warning',
            self::PickedUp => 'gray',
            self::InTransit, self::OutForDelivery => 'primary',
            self::Delivered => 'success',
        };
    }

    public function dotHex(): string
    {
        return match ($this) {
            self::Pending => '#B45309',
            self::Packing => '#A16207',
            self::PickedUp => '#525252',
            self::InTransit, self::OutForDelivery => '#5B21E6',
            self::Delivered => '#16A34A',
        };
    }

    public function textHex(): string
    {
        return match ($this) {
            self::Pending => '#92400E',
            self::Packing => '#854D0E',
            self::PickedUp => '#525252',
            self::InTransit, self::OutForDelivery => '#4C1D95',
            self::Delivered => '#15803D',
        };
    }

    public function bgHex(): string
    {
        return match ($this) {
            self::Pending => '#FFFBEB',
            self::Packing => '#FEFCE8',
            self::PickedUp => '#F4F4F5',
            self::InTransit, self::OutForDelivery => '#F1ECFE',
            self::Delivered => '#ECFDF3',
        };
    }

    public function borderHex(): string
    {
        return match ($this) {
            self::Pending => '#FDE68A',
            self::Packing => '#FEF08A',
            self::PickedUp => '#E5E5E7',
            self::InTransit, self::OutForDelivery => '#DDD6FE',
            self::Delivered => '#BBF7D0',
        };
    }

    public function stepIndex(): int
    {
        return match ($this) {
            self::Pending => 0,
            self::Packing => 1,
            self::PickedUp => 2,
            self::InTransit => 3,
            self::OutForDelivery => 4,
            self::Delivered => 5,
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
