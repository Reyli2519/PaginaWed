<?php

namespace Database\Seeders;

use App\Models\DigitalReceipt;
use Illuminate\Database\Seeder;

class ReceiptSeeder extends Seeder
{
    public function run(): void
    {
        if (DigitalReceipt::query()->count() > 0) {
            return;
        }

        DigitalReceipt::query()->create([
            'receipt_number' => 'REC-2026-0001',
            'issuer_name' => 'BitacoraWeb',
            'customer_name' => 'Comercial Los Andes C.A.',
            'customer_email' => 'pagos@losandes.com',
            'customer_phone' => '+58 4244969231',
            'currency' => 'USD',
            'subtotal' => 450.00,
            'tax_rate' => 16.00,
            'tax_amount' => 72.00,
            'total' => 522.00,
            'items' => [
                ['description' => 'Licencia BitacoraPOS Multimoneda', 'qty' => 1, 'unit_price' => 350.00, 'line_total' => 350.00],
                ['description' => 'Configuración inicial y capacitación', 'qty' => 1, 'unit_price' => 100.00, 'line_total' => 100.00],
            ],
            'notification_channel' => 'both',
            'notification_status' => 'enviado',
            'webhook_payload' => [
                'event' => 'receipt.issued',
                'receipt_number' => 'REC-2026-0001',
                'currency' => 'USD',
                'total' => 522.00,
                'channel' => 'both',
            ],
        ]);

        DigitalReceipt::query()->create([
            'receipt_number' => 'REC-2026-0002',
            'issuer_name' => 'BitacoraWeb',
            'customer_name' => 'Clínica Dental Sonrisa',
            'customer_email' => 'admin@sonrisa.ve',
            'customer_phone' => '+58 4148801122',
            'currency' => 'USD',
            'subtotal' => 280.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total' => 280.00,
            'items' => [
                ['description' => 'Implementación Portal AgendaPro', 'qty' => 1, 'unit_price' => 280.00, 'line_total' => 280.00],
            ],
            'notification_channel' => 'whatsapp',
            'notification_status' => 'enviado',
            'webhook_payload' => [
                'event' => 'receipt.issued',
                'receipt_number' => 'REC-2026-0002',
                'currency' => 'USD',
                'total' => 280.00,
                'channel' => 'whatsapp',
            ],
        ]);
    }
}
