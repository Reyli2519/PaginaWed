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
            'brand_name' => 'BitacoraWeb',
            'location_badge' => 'Desarrollo de Software · Venezuela',
            'hero_title' => 'Soluciones digitales y sistemas a la medida para hacer crecer tu negocio.',
            'hero_subtitle' => 'Espacio oficial para explorar demos funcionales, aplicaciones web y herramientas de gestión desarrolladas con código limpio y enfoque práctico.',
            'email' => 'reyliandersongonzalezdiaz@gmail.com',
            'phone' => '04244969231',
            'github_url' => 'https://github.com/Reyli2519/PaginaWed',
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
        $display = preg_replace('#^https?://#i', '', $this->github_url ?? '') ?: '';

        return preg_replace('#\.git$#i', '', $display) ?: $display;
    }

    public function getGithubHrefAttribute(): string
    {
        $url = trim($this->github_url ?? '');
        if ($url === '') {
            return 'https://github.com/';
        }

        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            $url = 'https://' . ltrim($url, '/');
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : 'https://github.com/';
    }

    public function getWhatsappHrefAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', $this->phone ?? '');
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '58' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }
}
