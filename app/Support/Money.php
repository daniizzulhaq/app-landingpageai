<?php

namespace App\Support;

final class Money
{
    /** "$1,234.50" */
    public static function usd(string|float|int|null $amount): string
    {
        return '$'.number_format((float) $amount, 2);
    }

    public static function toUnits(string $amount, int $decimals): int
    {
        return (int) bcmul($amount, bcpow('10', (string) $decimals), 0);
    }

    public static function fromUnits(int $units, int $decimals): string
    {
        return bcdiv((string) $units, bcpow('10', (string) $decimals), $decimals);
    }
}
