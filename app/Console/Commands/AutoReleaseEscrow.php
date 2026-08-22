<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class AutoReleaseEscrow extends Command
{
    protected $signature = 'orders:auto-release';

    protected $description = 'Release escrowed funds to sellers once the return window has passed with no return requested.';

    public function handle(OrderService $orders): int
    {
        $count = $orders->autoReleaseExpired();

        $this->info("Released {$count} order(s).");

        return self::SUCCESS;
    }
}
