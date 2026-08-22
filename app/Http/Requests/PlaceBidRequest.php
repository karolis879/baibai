<?php

namespace App\Http\Requests;

use App\Models\Bid;
use App\Models\Listing;
use Illuminate\Foundation\Http\FormRequest;

class PlaceBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Listing $listing */
        $listing = $this->route('listing');

        return $this->user() !== null && $this->user()->can('create', [Bid::class, $listing]);
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
        ];
    }
}
