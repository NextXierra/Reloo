<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductCondition: string implements HasColor, HasLabel
{
    case New = 'new';
    case LikeNew = 'like_new';
    case Good = 'good';
    case Fair = 'fair';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Grade S · 10/10',
            self::LikeNew => 'Grade A · 9.5/10',
            self::Good => 'Grade B+ · 8.7/10',
            self::Fair => 'Grade B · 7.8/10',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::New => 'success',
            self::LikeNew => 'primary',
            self::Good => 'warning',
            self::Fair => 'gray',
        };
    }

    public function dotHex(): string
    {
        return match ($this) {
            self::New => '#15803D',
            self::LikeNew => '#5B21E6',
            self::Good => '#A16207',
            self::Fair => '#7B7266',
        };
    }

    public function textHex(): string
    {
        return $this->dotHex();
    }

    public function conditionNote(): string
    {
        return match ($this) {
            self::New => 'BNIB, tag dan boks asli lengkap',
            self::LikeNew => 'Seperti baru, minim bekas pakai',
            self::Good => 'Bagus, patina pemakaian wajar',
            self::Fair => 'Cukup, tanda pakai terukur jelas',
        };
    }

    /**
     * @return array{label: string, dot: string, note: string}
     */
    public function gradeMeta(): array
    {
        return [
            'label' => $this->getLabel(),
            'dot' => $this->dotHex(),
            'note' => $this->conditionNote(),
        ];
    }
}
