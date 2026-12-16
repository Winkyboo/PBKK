<?php

namespace App\Support;

class Format
{
    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    public static function compactNumber(int $number): string
    {
        if ($number >= 1000) {
            return number_format($number / 1000, 1, ',', '.') . 'rb';
        }

        return (string) $number;
    }
}
