<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PayOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('pay', $this->route('order'));
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'string', Rule::in(['wallet', 'card'])],

            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],

            'card_number' => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^[0-9 ]{13,23}$/'],
            'card_expiry' => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^(0[1-9]|1[0-2])\/([0-9]{2})$/'],
            'card_cvv' => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^[0-9]{3,4}$/'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('payment_method') !== 'card' || $validator->errors()->has('card_expiry')) {
                return;
            }

            $expiry = (string) $this->input('card_expiry');
            [$month, $year] = array_pad(explode('/', $expiry, 2), 2, null);

            if ($month === null || $year === null) {
                return;
            }

            $expiresAt = Carbon::createFromDate((int) ('20'.$year), (int) $month, 1)->endOfMonth();

            if ($expiresAt->isPast()) {
                $validator->errors()->add('card_expiry', 'Kortelės galiojimo laikas pasibaigęs.');
            }
        });
    }

    public function shippingData(): array
    {
        return [
            'name' => $this->string('shipping_name')->trim()->toString(),
            'address' => $this->string('shipping_address')->trim()->toString(),
            'city' => $this->string('shipping_city')->trim()->toString(),
            'postal_code' => $this->string('shipping_postal_code')->trim()->toString(),
            'phone' => $this->filled('shipping_phone') ? $this->string('shipping_phone')->trim()->toString() : null,
        ];
    }
}
