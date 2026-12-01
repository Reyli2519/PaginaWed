<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBrandSettingRequest extends FormRequest
{
    protected $errorBag = 'brandSettings';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_name' => ['required', 'string', 'max:120'],
            'location_badge' => ['required', 'string', 'max:150'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:60'],
            'github_url' => ['required', 'url:http,https', 'max:255'],
            'footer_note' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'github_url.url' => 'El enlace de GitHub debe ser una URL válida (ej. https://github.com/usuario).',
            'email.email' => 'Ingresa un correo electrónico válido.',
        ];
    }
}
