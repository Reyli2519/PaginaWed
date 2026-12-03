<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingService extends Model
{
    protected $fillable = [
        'name',
        'category',
        'specialist_name',
        'duration_minutes',
        'price_usd',
        'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'price_usd' => 'float',
        'is_active' => 'boolean',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
