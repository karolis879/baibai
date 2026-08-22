<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public const CATEGORIES = [
        'elektronika',
        'automobiliai',
        'nekilnojamas turtas',
        'drabužiai',
        'sportas',
        'pramogos',
        'vaikams',
        'baldai',
        'paslaugos',
        'kita',
    ];

    public const CONDITIONS = ['new', 'like-new', 'good', 'fair', 'poor'];

    public const CITIES = [
        'vilnius',
        'kaunas',
        'klaipėda',
        'šiauliai',
        'panevėžys',
        'alytus',
        'marijampolė',
        'mažeikiai',
        'jonava',
        'utena',
    ];

    public function authorize(): bool
    {
        // Any authenticated, verified user can create a listing.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(self::CATEGORIES)],
            'condition' => ['required', 'string', Rule::in(self::CONDITIONS)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],

            'listing_type' => ['required', 'string', Rule::in(['fixed', 'auction'])],
            'price' => ['required', 'numeric', 'min:0.01', 'max:1000000'],

            'auction_duration_days' => ['required_if:listing_type,auction', 'nullable', 'integer', 'min:1', 'max:10'],
            'min_bid_increment' => ['nullable', 'numeric', 'min:0.50', 'max:100000'],
            'buy_now_price' => ['nullable', 'numeric', 'gt:price'],
            'reserve_price' => ['nullable', 'numeric', 'gte:price'],

            'city' => ['required', 'string', Rule::in(self::CITIES)],

            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],

            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
        ];
    }
}
