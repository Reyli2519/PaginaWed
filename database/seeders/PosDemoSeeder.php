<?php

namespace Database\Seeders;

use App\Models\PosProduct;
use App\Models\PosSale;
use Illuminate\Database\Seeder;

class PosDemoSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['sku' => 'TEC-001', 'name' => 'Mouse Inalámbrico Ergonómico', 'category' => 'Periféricos', 'price_usd' => 14.50, 'stock' => 24, 'min_stock' => 5],
            ['sku' => 'TEC-002', 'name' => 'Teclado Mecánico RGB Compacto', 'category' => 'Periféricos', 'price_usd' => 38.00, 'stock' => 12, 'min_stock' => 4],
            ['sku' => 'TEC-003', 'name' => 'SSD NVMe 500GB Alta Velocidad', 'category' => 'Almacenamiento', 'price_usd' => 45.00, 'stock' => 3, 'min_stock' => 5],
            ['sku' => 'TEC-004', 'name' => 'Audífonos USB con Micrófono', 'category' => 'Audio', 'price_usd' => 22.00, 'stock' => 16, 'min_stock' => 5],
            ['sku' => 'TEC-005', 'name' => 'Router Wi-Fi 6 Doble Banda', 'category' => 'Redes', 'price_usd' => 52.00, 'stock' => 4, 'min_stock' => 5],
            ['sku' => 'TEC-006', 'name' => 'Cable HDMI 2.1 Ultra HD (2m)', 'category' => 'Accesorios', 'price_usd' => 8.50, 'stock' => 35, 'min_stock' => 8],
            ['sku' => 'TEC-007', 'name' => 'Regulador de Voltaje 1200VA', 'category' => 'Energía', 'price_usd' => 29.00, 'stock' => 9, 'min_stock' => 4],
            ['sku' => 'TEC-008', 'name' => 'Webcam Full HD 1080p', 'category' => 'Video', 'price_usd' => 27.50, 'stock' => 2, 'min_stock' => 4],
        ];

        foreach ($products as $product) {
            PosProduct::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }

        if (PosSale::query()->count() === 0) {
            PosSale::query()->create([
                'invoice_number' => 'FAC-2026-0001',
                'customer_name' => 'Inversiones Valencia C.A.',
                'payment_method' => 'Pago Móvil Bs',
                'exchange_rate' => 62.50,
                'total_usd' => 67.00,
                'total_bs' => 4187.50,
                'items' => [
                    ['sku' => 'TEC-001', 'name' => 'Mouse Inalámbrico Ergonómico', 'qty' => 2, 'price_usd' => 14.50, 'subtotal_usd' => 29.00],
                    ['sku' => 'TEC-002', 'name' => 'Teclado Mecánico RGB Compacto', 'qty' => 1, 'price_usd' => 38.00, 'subtotal_usd' => 38.00],
                ],
            ]);

            PosSale::query()->create([
                'invoice_number' => 'FAC-2026-0002',
                'customer_name' => 'María Fernanda Gómez',
                'payment_method' => 'Efectivo USD',
                'exchange_rate' => 62.50,
                'total_usd' => 45.00,
                'total_bs' => 2812.50,
                'items' => [
                    ['sku' => 'TEC-003', 'name' => 'SSD NVMe 500GB Alta Velocidad', 'qty' => 1, 'price_usd' => 45.00, 'subtotal_usd' => 45.00],
                ],
            ]);
        }
    }
}
