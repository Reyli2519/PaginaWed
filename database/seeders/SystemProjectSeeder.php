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
                'description' => 'Plataforma integral de punto de venta (POS) y control de inventario para comercios y PyMEs. Gestiona catálogo de productos, alertas automáticas de stock mínimo, conversión en vivo USD/Bs (tasa BCV), facturación rápida, exportación CSV y cierre de caja diario.',
                'tags' => ['Laravel', 'POS Multimoneda', 'USD / Bs BCV', 'MySQL / SQLite', 'Tailwind CSS'],
                'demo_url' => '/apps/inventario-pos',
                'repository_url' => 'https://github.com/Reyli2519/BitacoraPOS',
                'cover_image' => '/images/systems/bitacorapos-cover.jpg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $webCategory?->id,
                'title' => 'AgendaPro · Portal de Citas y Reservas',
                'slug' => 'agendapro-portal-de-citas-y-reservas',
                'status' => 'En vivo',
                'description' => 'Sistema web de reservas y agenda inteligente para consultorios, barberías, talleres y empresas de servicios. Bloquea automáticamente horarios ocupados por servicio y fecha, gestiona estados y envía confirmaciones directas por WhatsApp.',
                'tags' => ['Laravel', 'Reservas Online', 'Agenda Dinámica', 'WhatsApp'],
                'demo_url' => '/apps/citas-reservas',
                'repository_url' => 'https://github.com/Reyli2519/AgendaPro',
                'cover_image' => '/images/systems/agendapro-cover.jpg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $apiCategory?->id,
                'title' => 'NotifyDocs API · Comprobantes y Alertas',
                'slug' => 'notifydocs-api-comprobantes-y-alertas',
                'status' => 'Open Source',
                'description' => 'Servicio backend REST JSON para emisión automática de comprobantes digitales con numeración correlativa, cálculo de IVA, consola interactiva en vivo y despacho de alertas de pedidos por correo y WhatsApp.',
                'tags' => ['PHP', 'Laravel API', 'REST JSON', 'Comprobantes'],
                'demo_url' => '/apps/api-comprobantes',
                'repository_url' => 'https://github.com/Reyli2519/NotifyDocs-API',
                'cover_image' => '/images/systems/notifydocs-cover.jpg',
                'is_featured' => true,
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
