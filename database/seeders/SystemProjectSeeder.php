<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SystemProject;
use Illuminate\Database\Seeder;

class SystemProjectSeeder extends Seeder
{
    public function run(): void
    {
        $posCategory = Category::query()->where('slug', 'gestion-pos')->first();
        $webCategory = Category::query()->where('slug', 'web-app')->first();
        $apiCategory = Category::query()->where('slug', 'api-bot')->first();

        $systems = [
            [
                'category_id' => $posCategory?->id,
                'title' => 'Sistema de Inventario y Ventas (Ejemplo)',
                'slug' => 'sistema-de-inventario-y-ventas-ejemplo',
                'status' => 'Demo',
                'description' => 'Plantilla de ejemplo: control de stock, registro de ventas en bolívares y divisas, alertas de reposición y cierre de caja diario.',
                'tags' => ['Laravel', 'Tailwind CSS', 'MySQL'],
                'demo_url' => null,
                'repository_url' => null,
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $webCategory?->id,
                'title' => 'Portal de Citas y Reservas (Ejemplo)',
                'slug' => 'portal-de-citas-y-reservas-ejemplo',
                'status' => 'En vivo',
                'description' => 'Plantilla de ejemplo: agenda web para consultorios o negocios locales con confirmación de horarios y panel de administración.',
                'tags' => ['Laravel', 'Blade', 'Tailwind CSS'],
                'demo_url' => null,
                'repository_url' => null,
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $apiCategory?->id,
                'title' => 'API de Notificaciones y Comprobantes (Ejemplo)',
                'slug' => 'api-de-notificaciones-y-comprobantes-ejemplo',
                'status' => 'Open Source',
                'description' => 'Plantilla de ejemplo: servicio backend para generar recibos en PDF y enviar alertas automáticas de pedidos.',
                'tags' => ['PHP', 'Laravel API', 'Docker'],
                'demo_url' => null,
                'repository_url' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
        ];

        foreach ($systems as $system) {
            if (! $system['category_id']) {
                continue;
            }

            SystemProject::query()->updateOrCreate(
                ['slug' => $system['slug']],
                $system
            );
        }
    }
}
