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
        $menuCategory = Category::query()->where('slug', 'menu-digital')->first();
        $catalogCategory = Category::query()->where('slug', 'catalogo-virtual')->first();
        $pymeCategory = Category::query()->where('slug', 'web-pyme')->first();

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
                'description' => 'Plataforma integral de punto de venta (POS) y control de inventario para comercios y PyMEs. Gestiona catálogo de productos, alertas automáticas de stock mínimo, tasa BCV oficial en vivo, facturación rápida, exportación CSV y cierre de caja diario.',
                'tags' => ['Laravel', 'POS Multimoneda', 'Tasa BCV en vivo', 'MySQL / SQLite'],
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
            [
                'category_id' => $menuCategory?->id,
                'title' => 'Sabor Urbano · Menú Digital Interactivo',
                'slug' => 'sabor-urbano-menu-digital',
                'status' => 'En vivo',
                'description' => 'Carta digital interactiva con código QR para restaurantes, cafés y comida rápida. Incluye categorías, precios automáticos en USD y bolívares (tasa BCV), carrito de pedidos y envío directo por WhatsApp para delivery o retiro en local.',
                'tags' => ['Menú Digital', 'Código QR', 'Pedidos WhatsApp', 'Tasa BCV'],
                'demo_url' => '/ejemplos/menu-digital',
                'repository_url' => null,
                'cover_image' => '/images/systems/menu-digital-cover.jpg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $catalogCategory?->id,
                'title' => 'ModaNova · Catálogo Virtual con Carrito',
                'slug' => 'modanova-catalogo-virtual',
                'status' => 'En vivo',
                'description' => 'Catálogo virtual autogestionable para tiendas de ropa, calzado, accesorios y emprendimientos. Permite buscar productos, seleccionar tallas o colores, calcular precios en USD/Bs y cerrar pedidos directo en WhatsApp.',
                'tags' => ['Catálogo Virtual', 'Tienda Online', 'WhatsApp', 'Tasa BCV'],
                'demo_url' => '/ejemplos/catalogo-virtual',
                'repository_url' => null,
                'cover_image' => '/images/systems/catalogo-virtual-cover.jpg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'category_id' => $pymeCategory?->id,
                'title' => 'Clínica Dental Sonrisa · Web Corporativa PyME',
                'slug' => 'clinica-sonrisa-web-pyme',
                'status' => 'En vivo',
                'description' => 'Sitio web moderno y adaptable a teléfonos diseñado para pequeñas empresas, consultorios y marcas locales que desean proyectar confianza, mostrar sus servicios y captar clientes desde Google y redes sociales.',
                'tags' => ['Web PyME', 'Landing Page', 'Diseño Móvil', 'SEO Local'],
                'demo_url' => '/ejemplos/web-pyme',
                'repository_url' => null,
                'cover_image' => '/images/systems/web-pyme-cover.jpg',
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
