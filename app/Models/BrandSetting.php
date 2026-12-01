<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'location_badge',
        'hero_title',
        'hero_subtitle',
        'email',
        'phone',
        'github_url',
        'footer_note',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'brand_name' => 'Tu Marca Dev',
            'location_badge' => 'Desarrollo de Software · Venezuela',
            'hero_title' => 'Soluciones digitales y sistemas a la medida para hacer crecer tu negocio.',
            'hero_subtitle' => 'Espacio oficial para explorar demos funcionales, aplicaciones web y herramientas de gestión desarrolladas con código limpio y enfoque práctico.',
            'email' => 'contacto@tumarca.com',
            'phone' => '+58 412 000 0000',
            'github_url' => 'https://github.com/tu-usuario',
            'footer_note' => 'Hecho en Venezuela',
        ]);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->brand_name ?? '')) ?: [];
        $parts = array_values(array_filter($parts));

        if (count($parts) === 0) {
            return 'TM';
        }

        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 2));
        }

        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
    }

    public function getGithubDisplayAttribute(): string
    {
        return preg_replace('#^https?://#i', '', $this->github_url ?? '') ?: '';
    }

    public function getGithubHrefAttribute(): string
    {
        $url = trim($this->github_url ?? '');
        if ($url === '') {
            return 'https://github.com/';
        }

        return str_starts_with($url, 'http://') || str_starts_with($url, 'https://')
            ? $url
            : 'https://' . $url;
    }
}
