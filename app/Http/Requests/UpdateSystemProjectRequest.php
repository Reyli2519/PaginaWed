<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSystemProjectRequest extends FormRequest
{
    protected $errorBag = 'editSystem';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'status' => ['required', 'string', 'in:En vivo,Demo,Open Source'],
            'description' => ['required', 'string', 'max:2000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'demo_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)/i'],
            'repository_url' => ['nullable', 'url:http,https', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_cover' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El nombre del sistema es obligatorio.',
            'category_id.required' => 'Debes seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'description.required' => 'Agrega una descripción breve del sistema.',
            'demo_url.url' => 'El enlace de demo debe ser una URL válida (ej. https://...).',
            'repository_url.url' => 'El enlace del repositorio debe ser una URL válida.',
            'cover_image.image' => 'La portada debe ser una imagen (JPG, PNG o WebP).',
            'cover_image.max' => 'La imagen de portada no debe superar los 3 MB.',
        ];
    }
}
