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

        // Eliminar antiguos slugs de plantilla de ejemplo si existen
        SystemProject::query()->whereIn('slug', [
            'sistema-de-inventario-y-ventas-ejemplo',
            'portal-de-citas-y-reservas-ejemplo',
            'api-de-notificaciones-y-comprobantes-ejemplo',
        ])->delete();

        $systems = [
            [
                'category_id' => $posCategory?->id,
                'title' => 'BitacoraPOS · Inventario y Ventas Multimoneda',
                'slug' => 'bitacorapos-inventario-y-ventas',
                'status' => 'En vivo',
                'description' => 'Plataforma integral de punto de venta (POS) y control de inventario para comercios y PyMEs. Gestiona catálogo de productos, alertas automáticas de stock mínimo, conversión en vivo USD/Bs (tasa BCV), carrito de facturación rápida, historial de ventas y cierre de caja diario.',
                'tags' => ['Laravel', 'POS Multimoneda', 'USD / Bs BCV', 'MySQL / SQLite', 'Tailwind CSS'],
                'demo_url' => '/demos/inventario-pos',
                'repository_url' => 'https://github.com/Reyli2519/PaginaWed',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $webCategory?->id,
                'title' => 'AgendaPro · Portal de Citas y Reservas',
                'slug' => 'agendapro-portal-de-citas-y-reservas',
                'status' => 'Demo',
                'description' => 'Sistema web de reservas y agenda inteligente para consultorios, barberías, talleres y empresas de servicios. Permite seleccionar servicio, especialista, fecha y bloque horario disponible, con confirmación inmediata y control de citas en tiempo real.',
                'tags' => ['Laravel', 'Reservas Online', 'Agenda Dinámica', 'Tailwind CSS'],
                'demo_url' => null,
                'repository_url' => 'https://github.com/Reyli2519/PaginaWed',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $apiCategory?->id,
                'title' => 'NotifyDocs API · Comprobantes y Alertas',
                'slug' => 'notifydocs-api-comprobantes-y-alertas',
                'status' => 'Open Source',
                'description' => 'Servicio backend REST para emisión automática de comprobantes digitales con numeración correlativa, validación de payloads JSON y despacho de notificaciones de pedidos por correo y WhatsApp.',
                'tags' => ['PHP', 'Laravel API', 'REST JSON', 'Comprobantes'],
                'demo_url' => null,
                'repository_url' => 'https://github.com/Reyli2519/PaginaWed',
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
