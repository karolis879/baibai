<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Any authenticated user can create a listing.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $categories = [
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

        $conditions = [
            'new',
            'like-new',
            'good',
            'fair',
            'poor',
        ];

        $cities = [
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

        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in($categories)],
            'condition' => ['required', 'string', Rule::in($conditions)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],

            'price' => ['required', 'numeric', 'min:0'],
            'city' => ['required', 'string', Rule::in($cities)],

            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],

            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
        ];
    }
}

