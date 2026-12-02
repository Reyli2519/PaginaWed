<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosSale extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'payment_method',
        'exchange_rate',
        'total_usd',
        'total_bs',
        'items',
    ];

    protected $casts = [
        'exchange_rate' => 'float',
        'total_usd' => 'float',
        'total_bs' => 'float',
        'items' => 'array',
    ];
}
