<?php

namespace App\Enums;

enum SentimentLabel: string
{
    case Positive = 'positive';
    case Neutral = 'neutral';
    case Negative = 'negative';

    public function label(): string
    {
        return match ($this) {
            self::Positive => 'Positive',
            self::Neutral => 'Neutral',
            self::Negative => 'Negative',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Positive => 'success',
            self::Neutral => 'warning',
            self::Negative => 'danger',
        };
    }
}
