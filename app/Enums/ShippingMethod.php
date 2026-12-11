<?php

namespace App\Enums;

enum ShippingMethod: string
{
    case Regular = 'regular';
    case SameDay = 'same_day';
    case Instant = 'instant';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Regular Fresh Courier',
            self::SameDay => 'Same-Day Cold Delivery',
            self::Instant => 'Instant Express (2–4 Hours)',
        };
    }

    public function eta(): string
    {
        return match ($this) {
            self::Regular => '1–2 business days',
            self::SameDay => 'Arrives today (insulated cold pack)',
            self::Instant => '2–4 hours direct courier',
        };
    }

    public function cost(): int
    {
        return match ($this) {
            self::Regular => 12000,
            self::SameDay => 22000,
            self::Instant => 35000,
        };
    }
}
