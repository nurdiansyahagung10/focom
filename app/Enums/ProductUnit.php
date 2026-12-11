<?php

namespace App\Enums;

enum ProductUnit: string
{
    case Kg = 'kg';
    case Gram = 'gram';
    case Piece = 'piece';
    case Pack = 'pack';

    public function label(): string
    {
        return match ($this) {
            self::Kg => 'kg',
            self::Gram => 'gram',
            self::Piece => 'piece',
            self::Pack => 'pack',
        };
    }

    public function displayName(): string
    {
        return match ($this) {
            self::Kg => 'Kilogram (kg)',
            self::Gram => 'Gram (g)',
            self::Piece => 'Piece (pcs)',
            self::Pack => 'Pack',
        };
    }
}
