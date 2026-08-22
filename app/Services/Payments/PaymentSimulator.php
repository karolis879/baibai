<?php

namespace App\Services\Payments;

/**
 * Simulated card processor for a marketplace that has no real payment gateway.
 *
 * This never talks to a real network and never persists a raw card number or
 * CVV anywhere — callers must only keep the returned CardChargeResult (which
 * carries a masked last4), not the input. It exists purely so the escrow flow
 * (checkout -> capture -> hold -> release/refund) can be built and tested
 * end-to-end today, with a single seam (this class) to swap for a real
 * gateway (Stripe etc.) later without touching OrderService/WalletService.
 *
 * Test numbers, Stripe-test-card style:
 *  - 4000000000000002 always declines ("card_declined").
 *  - 4000000000009995 always declines ("insufficient_funds").
 *  - Any other number that passes the Luhn check succeeds.
 */
class PaymentSimulator
{
    private const DECLINED_NUMBERS = [
        '4000000000000002' => 'card_declined',
        '4000000000009995' => 'insufficient_funds',
    ];

    public function charge(string $cardNumber, string $expiry, string $cvv, int $amountCents): CardChargeResult
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        $last4 = substr($digits, -4);

        if (! $this->passesLuhn($digits)) {
            return new CardChargeResult(success: false, last4: $last4, declineReason: 'invalid_number');
        }

        if (isset(self::DECLINED_NUMBERS[$digits])) {
            return new CardChargeResult(success: false, last4: $last4, declineReason: self::DECLINED_NUMBERS[$digits]);
        }

        return new CardChargeResult(success: true, last4: $last4);
    }

    private function passesLuhn(string $digits): bool
    {
        if ($digits === '' || ! ctype_digit($digits) || strlen($digits) < 13 || strlen($digits) > 19) {
            return false;
        }

        $sum = 0;
        $alternate = false;

        for ($i = strlen($digits) - 1; $i >= 0; $i--) {
            $digit = (int) $digits[$i];

            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $alternate = ! $alternate;
        }

        return $sum % 10 === 0;
    }
}
