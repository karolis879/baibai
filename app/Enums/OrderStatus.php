<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case ReturnRequested = 'return_requested';
    case Disputed = 'disputed';
    case Completed = 'completed';
    case Refunded = 'refunded';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Laukiama apmokėjimo',
            self::Paid => 'Apmokėta (saugoma BaiBai)',
            self::Shipped => 'Išsiųsta',
            self::Delivered => 'Pristatyta',
            self::ReturnRequested => 'Prašoma grąžinti',
            self::Disputed => 'Ginčas',
            self::Completed => 'Užbaigta',
            self::Refunded => 'Grąžinta',
            self::Cancelled => 'Atšaukta',
        };
    }

    /** Terminal statuses where no further transitions are allowed. */
    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Refunded, self::Cancelled], true);
    }
}
