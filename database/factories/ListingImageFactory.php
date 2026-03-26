<?php

namespace Database\Factories;

use App\Models\ListingImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingImage>
 */
class ListingImageFactory extends Factory
{
    protected $model = ListingImage::class;

    public function definition(): array
    {
        $seed = fake()->unique()->numberBetween(1, 1000000);

        return [
            'path' => "https://picsum.photos/seed/{$seed}/800/600",
            'is_primary' => false,
            'sort_order' => 0,
        ];
    }
}

