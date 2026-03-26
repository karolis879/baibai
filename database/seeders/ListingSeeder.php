<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->select('id')->get();

        // If no users exist, create a small demo set.
        if ($users->isEmpty()) {
            $users = User::factory(10)->create()->take(10);
        }

        foreach ($users as $user) {
            Listing::factory()
                ->for($user)
                ->count(4)
                ->create();
        }
    }
}

