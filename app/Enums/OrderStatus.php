<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Processing => 'Processing',
            self::Shipped => 'Shipped',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed => 'brand',
            self::Processing => 'lime',
            self::Shipped => 'brand',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed], true);
    }

    public function progressStep(): int
    {
        return match ($this) {
            self::Pending => 1,
            self::Confirmed => 2,
            self::Processing => 3,
            self::Shipped => 4,
            self::Delivered => 5,
            self::Cancelled => 0,
        };
    }
}
