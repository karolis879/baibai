<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marketplace escrow/auction lifecycle jobs. In production these run via the
// system cron calling `php artisan schedule:run` every minute; tests invoke
// the underlying commands/services directly rather than waiting on this.
Schedule::command('auctions:close')->everyMinute();
Schedule::command('orders:expire-unpaid')->everyMinute();
Schedule::command('orders:auto-confirm-delivery')->hourly();
Schedule::command('orders:auto-release')->hourly();
