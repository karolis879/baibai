<?php

namespace App\Enums;

enum WalletTransactionReason: string
{
    case OrderPayment = 'order_payment';
    case OrderRelease = 'order_release';
    case OrderRefund = 'order_refund';
    case Withdrawal = 'withdrawal';

    public function label(): string
    {
        return match ($this) {
            self::OrderPayment => 'Mokėjimas už užsakymą',
            self::OrderRelease => 'Lėšos už parduotą prekę',
            self::OrderRefund => 'Grąžinimas',
            self::Withdrawal => 'Išsigryninimas',
        };
    }
}
