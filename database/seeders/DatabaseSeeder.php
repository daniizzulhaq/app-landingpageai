<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            CategorySeeder::class,
            PaymentMethodSeeder::class,
            ProductSeeder::class,
            FaqSeeder::class,
        ]);

        // Fake admin, wallets, orders and reviews: only on a developer machine.
        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
