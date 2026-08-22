<?php

namespace Database\Seeders;

use App\Enums\WalletTransactionReason;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $wallets = app(WalletService::class);

        // Known demo accounts (all password: "password") so the flow can be
        // clicked through immediately without registering fresh accounts.
        $buyer = User::factory()->create([
            'name' => 'Ieva Pirkėja',
            'email' => 'pirkejas@baibai.lt',
            'password' => Hash::make('password'),
        ]);
        $wallets->credit($buyer, 50000, WalletTransactionReason::OrderRefund, meta: ['note' => 'demo top-up']);

        User::factory()->create([
            'name' => 'Tomas Pardavėjas',
            'email' => 'pardavejas@baibai.lt',
            'password' => Hash::make('password'),
        ]);

        $admin = User::factory()->create([
            'name' => 'BaiBai Administratorius',
            'email' => 'admin@baibai.lt',
            'password' => Hash::make('password'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        User::factory(15)->create();
    }
}
