<?php

namespace App\Support;

/**
 * All money-bearing tables (orders, wallets, bids) store integer cents to
 * avoid float rounding bugs; `listings.price` stays a decimal(10,2) column
 * for display/back-compat with existing views, so this is the single place
 * that converts between the two.
 */
final class Money
{
    public static function toCents(string|int|float $euros): int
    {
        return (int) round(((float) $euros) * 100);
    }

    public static function toEuros(int $cents): float
    {
        return round($cents / 100, 2);
    }
}
