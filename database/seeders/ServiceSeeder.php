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
                'description' => 'Paneles administrativos, control de inventario, facturación multimoneda y portales internos accesibles desde cualquier dispositivo.',
                'icon' => 'monitor-smartphone',
                'accent_color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'title' => 'Páginas Web para PyMEs',
                'description' => 'Sitios web modernos, rápidos y 100% adaptados a teléfonos para empresas pequeñas que quieren mejorar su imagen y atraer más clientes.',
                'icon' => 'globe',
                'accent_color' => 'cyan',
                'sort_order' => 2,
            ],
            [
                'title' => 'Menús Digitales con QR',
                'description' => 'Cartas interactivas para restaurantes, cafés y comida rápida con pedidos directos a WhatsApp, precios en USD/Bs y acceso por código QR.',
                'icon' => 'utensils',
                'accent_color' => 'indigo',
                'sort_order' => 3,
            ],
            [
                'title' => 'Catálogos Virtuales y Tiendas',
                'description' => 'Vitrinas online con buscador, categorías, selección de variantes y carrito de compras que envía el pedido listo por WhatsApp.',
                'icon' => 'shopping-bag',
                'accent_color' => 'emerald',
                'sort_order' => 4,
            ],
            [
                'title' => 'APIs y Bases de Datos',
                'description' => 'Arquitecturas ordenadas para conectar tus aplicaciones móviles, tiendas o reportes con datos seguros en la nube.',
                'icon' => 'database',
                'accent_color' => 'cyan',
                'sort_order' => 5,
            ],
            [
                'title' => 'Automatización y Soporte',
                'description' => 'Integración con notificaciones, generación de comprobantes digitales, tasa BCV automática y mantenimiento continuo.',
                'icon' => 'workflow',
                'accent_color' => 'indigo',
                'sort_order' => 6,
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
