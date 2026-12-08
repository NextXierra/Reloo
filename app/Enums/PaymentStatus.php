<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case WaitingVerification = 'waiting_verification';
    case Paid = 'paid';
    case Expired = 'expired';
    case Failed = 'failed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Belum dibayar',
            self::WaitingVerification => 'Menunggu verifikasi',
            self::Paid => 'Lunas',
            self::Expired => 'Kedaluwarsa',
            self::Failed => 'Gagal',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'warning',
            self::WaitingVerification => 'primary',
            self::Paid => 'success',
            self::Expired, self::Failed => 'danger',
        };
    }

    public function dotHex(): string
    {
        return match ($this) {
            self::Pending => '#B45309',
            self::WaitingVerification => '#5B21E6',
            self::Paid => '#16A34A',
            self::Expired, self::Failed => '#DC2626',
        };
    }

    public function textHex(): string
    {
        return match ($this) {
            self::Pending => '#92400E',
            self::WaitingVerification => '#4C1D95',
            self::Paid => '#15803D',
            self::Expired, self::Failed => '#B91C1C',
        };
    }

    public function bgHex(): string
    {
        return match ($this) {
            self::Pending => '#FFFBEB',
            self::WaitingVerification => '#F1ECFE',
            self::Paid => '#ECFDF3',
            self::Expired, self::Failed => '#FEF2F2',
        };
    }

    public function borderHex(): string
    {
        return match ($this) {
            self::Pending => '#FDE68A',
            self::WaitingVerification => '#DDD6FE',
            self::Paid => '#BBF7D0',
            self::Expired, self::Failed => '#FECACA',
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
