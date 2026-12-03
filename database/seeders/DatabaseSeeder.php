<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            BrandSettingSeeder::class,
            CategorySeeder::class,
            ServiceSeeder::class,
            SystemProjectSeeder::class,
            PricingPlanSeeder::class,
            PosDemoSeeder::class,
            BookingSeeder::class,
            ReceiptSeeder::class,
        ]);
    }
}
