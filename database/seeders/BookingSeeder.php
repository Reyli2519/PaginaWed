<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\BookingService;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Consulta Médica General', 'category' => 'Salud', 'specialist_name' => 'Dra. Valentina Ríos', 'duration_minutes' => 45, 'price_usd' => 35.00],
            ['name' => 'Limpieza Dental Profesional', 'category' => 'Odontología', 'specialist_name' => 'Dr. Andrés Mendoza', 'duration_minutes' => 60, 'price_usd' => 45.00],
            ['name' => 'Corte Ejecutivo + Barba', 'category' => 'Barbería', 'specialist_name' => 'Carlos Zambrano', 'duration_minutes' => 45, 'price_usd' => 15.00],
            ['name' => 'Auditoría de Sistemas y Redes', 'category' => 'Consultoría IT', 'specialist_name' => 'Ing. Reyli González', 'duration_minutes' => 60, 'price_usd' => 60.00],
            ['name' => 'Mantenimiento Preventivo PC / Laptop', 'category' => 'Soporte Técnico', 'specialist_name' => 'Luis Paredes', 'duration_minutes' => 90, 'price_usd' => 25.00],
        ];

        foreach ($services as $service) {
            BookingService::query()->updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        if (Appointment::query()->count() === 0) {
            $first = BookingService::query()->where('name', 'Consulta Médica General')->first();
            $second = BookingService::query()->where('name', 'Auditoría de Sistemas y Redes')->first();
            $third = BookingService::query()->where('name', 'Corte Ejecutivo + Barba')->first();

            if ($first) {
                Appointment::query()->create([
                    'booking_code' => 'CIT-2026-0001',
                    'booking_service_id' => $first->id,
                    'customer_name' => 'Ana Gabriela Torres',
                    'customer_email' => 'ana.torres@correo.com',
                    'customer_phone' => '+58 4145550192',
                    'appointment_date' => now()->addDay()->toDateString(),
                    'appointment_time' => '09:00',
                    'status' => 'confirmada',
                    'notes' => 'Primera consulta de control anual.',
                ]);
            }

            if ($second) {
                Appointment::query()->create([
                    'booking_code' => 'CIT-2026-0002',
                    'booking_service_id' => $second->id,
                    'customer_name' => 'Distribuidora El Centro C.A.',
                    'customer_email' => 'gerencia@elcentro.com',
                    'customer_phone' => '+58 4245550821',
                    'appointment_date' => now()->addDay()->toDateString(),
                    'appointment_time' => '11:00',
                    'status' => 'pendiente',
                    'notes' => 'Evaluación de infraestructura para sistema POS.',
                ]);
            }

            if ($third) {
                Appointment::query()->create([
                    'booking_code' => 'CIT-2026-0003',
                    'booking_service_id' => $third->id,
                    'customer_name' => 'José Miguel Herrera',
                    'customer_email' => 'jose.herrera@correo.com',
                    'customer_phone' => '+58 4125550344',
                    'appointment_date' => now()->addDays(2)->toDateString(),
                    'appointment_time' => '15:00',
                    'status' => 'confirmada',
                    'notes' => null,
                ]);
            }
        }
    }
}
