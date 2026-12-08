<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ShippingStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu pickup',
            self::PickedUp => 'Dijemput kurir',
            self::InTransit => 'Dalam perjalanan',
            self::Delivered => 'Terkirim',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'warning',
            self::PickedUp => 'gray',
            self::InTransit => 'primary',
            self::Delivered => 'success',
        };
    }

    public function dotHex(): string
    {
        return match ($this) {
            self::Pending => '#B45309',
            self::PickedUp => '#525252',
            self::InTransit => '#5B21E6',
            self::Delivered => '#16A34A',
        };
    }

    public function textHex(): string
    {
        return match ($this) {
            self::Pending => '#92400E',
            self::PickedUp => '#525252',
            self::InTransit => '#4C1D95',
            self::Delivered => '#15803D',
        };
    }

    public function bgHex(): string
    {
        return match ($this) {
            self::Pending => '#FFFBEB',
            self::PickedUp => '#F4F4F5',
            self::InTransit => '#F1ECFE',
            self::Delivered => '#ECFDF3',
        };
    }

    public function borderHex(): string
    {
        return match ($this) {
            self::Pending => '#FDE68A',
            self::PickedUp => '#E5E5E7',
            self::InTransit => '#DDD6FE',
            self::Delivered => '#BBF7D0',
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
