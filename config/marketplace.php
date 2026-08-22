<?php

return [

    // Percentage of the sale price BaiBai keeps when releasing funds to a seller.
    'commission_rate' => (float) env('MARKETPLACE_COMMISSION_RATE', 0.08),

    // Days a buyer has, after confirming delivery, to request a return before funds auto-release.
    'return_window_days' => (int) env('MARKETPLACE_RETURN_WINDOW_DAYS', 14),

    // Days after "shipped" before delivery auto-confirms if the buyer never confirms it themselves.
    'auto_confirm_days' => (int) env('MARKETPLACE_AUTO_CONFIRM_DAYS', 14),

    // Minutes a fixed-price listing is reserved for a buyer while they complete payment.
    'reservation_minutes' => (int) env('MARKETPLACE_RESERVATION_MINUTES', 15),

    // Hours an auction winner has to pay before the win expires.
    'auction_payment_deadline_hours' => (int) env('MARKETPLACE_AUCTION_PAYMENT_DEADLINE_HOURS', 48),

    // Bids placed within this many minutes of the end extend the auction by the same amount.
    'anti_snipe_minutes' => (int) env('MARKETPLACE_ANTI_SNIPE_MINUTES', 2),

    // Default minimum bid increment (EUR) when a seller doesn't set a custom one.
    'default_min_bid_increment' => (float) env('MARKETPLACE_DEFAULT_MIN_BID_INCREMENT', 1.00),

];
