<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Active = 'active';
    case PendingPayment = 'pending_payment';
    case Sold = 'sold';
    case Ended = 'ended';
    case EndedNoSale = 'ended_no_sale';
    case Cancelled = 'cancelled';
}
