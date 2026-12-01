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
                'brand_name' => 'Tu Marca Dev',
                'location_badge' => 'Desarrollo de Software · Venezuela',
                'hero_title' => 'Soluciones digitales y sistemas a la medida para hacer crecer tu negocio.',
                'hero_subtitle' => 'Espacio oficial para explorar demos funcionales, aplicaciones web y herramientas de gestión desarrolladas con código limpio y enfoque práctico.',
                'email' => 'contacto@tumarca.com',
                'phone' => '+58 412 000 0000',
                'github_url' => 'https://github.com/tu-usuario',
                'footer_note' => 'Hecho en Venezuela',
            ]
        );
    }
}
