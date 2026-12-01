<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BrandSettingSeeder::class,
            CategorySeeder::class,
            ServiceSeeder::class,
            SystemProjectSeeder::class,
        ]);
    }
}
