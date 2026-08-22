<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Cancel reservations and auction wins that were never paid within their deadline.';

    public function handle(OrderService $orders): int
    {
        $count = $orders->expireUnpaid();

        $this->info("Expired {$count} unpaid order(s).");

        return self::SUCCESS;
    }
}
