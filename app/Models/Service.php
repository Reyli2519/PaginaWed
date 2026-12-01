<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'accent_color',
        'sort_order',
    ];

    public function getIconWrapperClassesAttribute(): string
    {
        return match ($this->accent_color) {
            'cyan' => 'bg-cyan-500/15 text-cyan-400',
            'indigo' => 'bg-indigo-500/15 text-indigo-400',
            default => 'bg-emerald-500/15 text-emerald-400',
        };
    }
}
