<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web App', 'slug' => 'web-app', 'color' => 'emerald', 'sort_order' => 1],
            ['name' => 'Gestión / POS', 'slug' => 'gestion-pos', 'color' => 'cyan', 'sort_order' => 2],
            ['name' => 'API / Bot', 'slug' => 'api-bot', 'color' => 'indigo', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
