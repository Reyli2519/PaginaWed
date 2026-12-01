<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Sistemas Web a Medida',
                'description' => 'Paneles administrativos, control de inventario, facturación y portales internos accesibles desde cualquier navegador.',
                'icon' => 'monitor-smartphone',
                'accent_color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'title' => 'APIs y Bases de Datos',
                'description' => 'Arquitecturas ordenadas para conectar tus aplicaciones móviles, tiendas o reportes con datos seguros en la nube.',
                'icon' => 'database',
                'accent_color' => 'cyan',
                'sort_order' => 2,
            ],
            [
                'title' => 'Automatización y Soporte',
                'description' => 'Integración con notificaciones, generación de comprobantes PDF, bots y mantenimiento continuo de tus plataformas.',
                'icon' => 'workflow',
                'accent_color' => 'indigo',
                'sort_order' => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}
