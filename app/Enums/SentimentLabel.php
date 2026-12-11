<?php

namespace App\Enums;

enum SentimentLabel: string
{
    case Positive = 'positive';
    case Negative = 'negative';

    public function label(): string
    {
        return match ($this) {
            self::Positive => 'Positive',
            self::Negative => 'Negative',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Positive => 'success',
            self::Negative => 'danger',
        };
    }
}
