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
                'hero_title' => 'Sistemas a la medida, páginas web, menús digitales y catálogos virtuales para hacer crecer tu negocio.',
                'hero_subtitle' => 'Ayudamos a pequeñas empresas, comercios y emprendedores a profesionalizar su marca con páginas web modernas, menús digitales con QR, catálogos virtuales y sistemas de gestión conectados a tasa BCV.',
                'email' => 'bitacoraweb02@gmail.com',
                'phone' => '04244969231',
                'github_url' => 'https://github.com/Reyli2519/PaginaWed',
                'footer_note' => 'Hecho en Venezuela',
            ]
        );
    }
}
