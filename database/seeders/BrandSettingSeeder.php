<?php

namespace Database\Seeders;

use App\Models\BrandSetting;
use Illuminate\Database\Seeder;

class BrandSettingSeeder extends Seeder
{
    public function run(): void
    {
        BrandSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'BitacoraWeb',
                'location_badge' => 'Desarrollo de Software · Venezuela',
                'hero_title' => 'Soluciones digitales y sistemas a la medida para hacer crecer tu negocio.',
                'hero_subtitle' => 'Espacio oficial para explorar demos funcionales, aplicaciones web y herramientas de gestión desarrolladas con código limpio y enfoque práctico.',
                'email' => 'reyliandersongonzalezdiaz@gmail.com',
                'phone' => '04244969231',
                'github_url' => 'https://github.com/Reyli2519/PaginaWed',
                'footer_note' => 'Hecho en Venezuela',
            ]
        );
    }
}
