<?php

namespace App\Support;

final class Currency
{
    /**
     * Format an integer Rupiah amount into Indonesian Rupiah display string.
     */
    public static function formatIdr(int|float $amount): string
    {
        $rounded = (int) round($amount);
        $prefix = $rounded < 0 ? '-Rp ' : 'Rp ';

        return $prefix.number_format(abs($rounded), 0, ',', '.');
    }
}
