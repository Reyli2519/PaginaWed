<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalReceipt extends Model
{
    protected $fillable = [
        'receipt_number',
        'issuer_name',
        'customer_name',
        'customer_email',
        'customer_phone',
        'currency',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'items',
        'notification_channel',
        'notification_status',
        'webhook_payload',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'tax_rate' => 'float',
        'tax_amount' => 'float',
        'total' => 'float',
        'items' => 'array',
        'webhook_payload' => 'array',
    ];

    public function getCurrencySymbolAttribute(): string
    {
        return $this->currency === 'VES' ? 'Bs. ' : '$';
    }

    public function getWhatsappShareUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->customer_phone);
        if (! $digits || strlen($digits) < 9) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '58' . substr($digits, 1);
        }

        $text = "Hola {$this->customer_name}, adjuntamos el comprobante {$this->receipt_number} emitido por {$this->issuer_name} por un total de {$this->currency_symbol}" . number_format($this->total, 2) . '.';

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
