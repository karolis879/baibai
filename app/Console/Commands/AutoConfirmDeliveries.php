<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class AutoConfirmDeliveries extends Command
{
    protected $signature = 'orders:auto-confirm-delivery';

    protected $description = 'Auto-confirm delivery for shipped orders the buyer never confirmed themselves.';

    public function handle(OrderService $orders): int
    {
        $count = $orders->autoConfirmDeliveries();

        $this->info("Auto-confirmed {$count} delivery(ies).");

        return self::SUCCESS;
    }
}
