<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'booking_code',
        'booking_service_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'appointment_date',
        'appointment_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(BookingService::class, 'booking_service_id');
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            'confirmada' => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300',
            'completada' => 'border-cyan-500/40 bg-cyan-500/15 text-cyan-300',
            'cancelada' => 'border-rose-500/40 bg-rose-500/15 text-rose-300',
            default => 'border-amber-500/40 bg-amber-500/15 text-amber-300',
        };
    }

    public function getWhatsappReminderUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->customer_phone);
        if (! $digits || strlen($digits) < 9) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '58' . substr($digits, 1);
        }

        $serviceName = $this->service?->name ?? 'tu servicio';
        $dateFormatted = $this->appointment_date?->format('d/m/Y') ?? '';
        $text = "Hola {$this->customer_name}, confirmamos tu cita ({$this->booking_code}) para {$serviceName} el {$dateFormatted} a las {$this->appointment_time}.";

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
