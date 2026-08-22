<?php

namespace App\Console\Commands;

use App\Services\BiddingService;
use Illuminate\Console\Command;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close';

    protected $description = 'Close auctions whose end time has passed, reserving an order for the winning bidder.';

    public function handle(BiddingService $bidding): int
    {
        $count = $bidding->closeExpiredAuctions();

        $this->info("Closed {$count} auction(s).");

        return self::SUCCESS;
    }
}
