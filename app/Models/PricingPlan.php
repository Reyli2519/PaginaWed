<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'name',
        'tag',
        'price_usd',
        'price_label',
        'description',
        'features',
        'cta_text',
        'wa_text',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_usd' => 'float',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getFormattedPriceUsdAttribute(): string
    {
        if ($this->price_usd === null) {
            return $this->price_label ?: 'A medida';
        }

        return fmod($this->price_usd, 1.0) === 0.0
            ? number_format($this->price_usd, 0, '.', '')
            : number_format($this->price_usd, 2, '.', '');
    }

    public function getResolvedWaTextAttribute(): string
    {
        if ($this->wa_text) {
            return $this->wa_text;
        }

        $pricePart = $this->price_usd !== null
            ? " (desde \${$this->formatted_price_usd})"
            : '';

        return "Hola BitacoraWeb, me interesa el plan {$this->name}{$pricePart}. ¿Podemos conversar?";
    }
}
