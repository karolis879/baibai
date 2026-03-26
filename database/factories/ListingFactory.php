<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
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

        $title = fake()->words(3, true);

        return [
            'user_id' => User::factory(),
            'title' => ucfirst($title),
            'category' => fake()->randomElement($categories),
            'condition' => fake()->randomElement($conditions),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 10, 2500),
            'city' => fake()->randomElement($cities),
            'phone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
        ];
    }

    public function configure(): self
    {
        return $this->afterCreating(function (Listing $listing) {
            $imagesCount = fake()->numberBetween(1, 4);

            for ($i = 0; $i < $imagesCount; $i++) {
                $seed = "{$listing->id}-{$i}";

                $listing->images()->create([
                    'path' => "https://picsum.photos/seed/{$seed}/800/600",
                    'is_primary' => $i === 0,
                    'sort_order' => $i,
                ]);
            }
        });
    }
}

