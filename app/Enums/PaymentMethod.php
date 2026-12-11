<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cod';
    case SimulatedTransfer = 'simulated_transfer';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Cash on Delivery (COD)',
            self::SimulatedTransfer => 'Instant Bank Transfer (Simulated)',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Pay in cash directly to our courier when your fresh fruits arrive.',
            self::SimulatedTransfer => 'Simulated instant confirmation — architecture ready for Midtrans/Xendit integration.',
        };
    }
}
