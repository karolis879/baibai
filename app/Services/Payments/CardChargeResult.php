<?php

namespace App\Services\Payments;

final class CardChargeResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $last4,
        public readonly ?string $declineReason = null,
    ) {}
}
