<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class SystemProject extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'status',
        'description',
        'tags',
        'demo_url',
        'repository_url',
        'cover_image',
        'is_featured',
        'is_published',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            'En vivo' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'Open Source' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
            default => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        };
    }

    public function getPrimaryUrlAttribute(): ?string
    {
        return $this->demo_url ?: $this->repository_url;
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        if (str_starts_with($this->cover_image, '/')) {
            return asset(ltrim($this->cover_image, '/'));
        }

        return Storage::url($this->cover_image);
    }
}
