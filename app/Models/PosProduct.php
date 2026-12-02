<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosProduct extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'price_usd',
        'stock',
        'min_stock',
    ];

    protected $casts = [
        'price_usd' => 'float',
        'stock' => 'integer',
        'min_stock' => 'integer',
    ];

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
