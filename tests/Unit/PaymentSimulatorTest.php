<?php

use App\Services\Payments\PaymentSimulator;

beforeEach(function () {
    $this->simulator = new PaymentSimulator;
});

test('a valid Luhn test card succeeds and only exposes a masked last4', function () {
    $result = $this->simulator->charge('4242 4242 4242 4242', '12/30', '123', 10000);

    expect($result->success)->toBeTrue()
        ->and($result->last4)->toBe('4242')
        ->and($result->declineReason)->toBeNull();
});

test('a number that fails the Luhn check is rejected as invalid', function () {
    $result = $this->simulator->charge('4242424242424241', '12/30', '123', 10000);

    expect($result->success)->toBeFalse()
        ->and($result->declineReason)->toBe('invalid_number');
});

test('the hardcoded decline test numbers always fail with their specific reason', function () {
    $declined = $this->simulator->charge('4000000000000002', '12/30', '123', 10000);
    $insufficient = $this->simulator->charge('4000000000009995', '12/30', '123', 10000);

    expect($declined->success)->toBeFalse()
        ->and($declined->declineReason)->toBe('card_declined');

    expect($insufficient->success)->toBeFalse()
        ->and($insufficient->declineReason)->toBe('insufficient_funds');
});
