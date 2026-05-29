<?php

namespace App\Support;

class Currency
{
    public static function cop(float|int|string|null $amount): string
    {
        return 'COP $' . number_format((float) $amount, 0, ',', '.');
    }
}
