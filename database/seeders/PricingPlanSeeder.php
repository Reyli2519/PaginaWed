<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        if (PricingPlan::query()->count() > 0) {
            return;
        }

        $plans = [
            [
                'name' => 'Menú Digital QR',
                'tag' => 'Restaurantes y cafés',
                'price_usd' => 50,
                'price_label' => 'A medida',
                'description' => 'Carta interactiva escaneable con código QR para recibir pedidos directo en tu WhatsApp.',
                'features' => [
                    'Categorías y fotos de tus platos',
                    'Precios en USD y Bs (Tasa BCV)',
                    'Carrito de pedidos directo a WhatsApp',
                    'Código QR listo para imprimir en mesas',
                ],
                'cta_text' => 'Quiero mi Menú QR',
                'wa_text' => 'Hola BitacoraWeb, me interesa el plan Menú Digital QR (desde $50). ¿Podemos conversar?',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Catálogo Virtual',
                'tag' => 'Tiendas y emprendedores',
                'price_usd' => 70,
                'price_label' => 'A medida',
                'description' => 'Vitrina online moderna para mostrar tus productos, tallas/colores y cerrar ventas rápido.',
                'features' => [
                    'Buscador y filtros por categoría',
                    'Selector de tallas, colores o variantes',
                    'Bolsa de pedidos con envío a WhatsApp',
                    'Conversión automática a tasa BCV',
                ],
                'cta_text' => 'Quiero mi Catálogo',
                'wa_text' => 'Hola BitacoraWeb, me interesa el plan Catálogo Virtual (desde $70). ¿Podemos conversar?',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Web Corporativa PyME',
                'tag' => 'Más popular',
                'price_usd' => 120,
                'price_label' => 'A medida',
                'description' => 'Sitio web profesional para empresas pequeñas, consultorios y marcas que buscan destacar.',
                'features' => [
                    'Diseño exclusivo adaptable a teléfonos',
                    'Secciones de servicios, marca y testimonios',
                    'Formulario de contacto + botón WhatsApp',
                    'SEO básico y vista previa para redes sociales',
                ],
                'cta_text' => 'Solicitar Web PyME',
                'wa_text' => 'Hola BitacoraWeb, me interesa el plan Web Corporativa PyME (desde $120). ¿Podemos conversar?',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sistema a la Medida',
                'tag' => 'POS · Citas · API',
                'price_usd' => null,
                'price_label' => 'A medida',
                'description' => 'Software empresarial completo con base de datos, usuarios, reportes y automatización.',
                'features' => [
                    'Inventario, facturación POS o reservas',
                    'Panel administrativo con roles y seguridad',
                    'Integraciones API, CSV y comprobantes',
                    'Acompañamiento técnico y escalabilidad',
                ],
                'cta_text' => 'Cotizar sistema',
                'wa_text' => 'Hola BitacoraWeb, necesito cotizar un Sistema a la Medida para mi empresa.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::query()->create($plan);
        }
    }
}
