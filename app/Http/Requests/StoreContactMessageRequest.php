<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_contact' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            'system_project_id' => ['nullable', 'integer', 'exists:system_projects,id'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'sender_name.required' => 'Por favor indica tu nombre o empresa.',
            'sender_contact.required' => 'Indica tu correo o número de WhatsApp para responderte.',
            'message.required' => 'Cuéntanos brevemente qué sistema necesitas.',
        ];
    }
}
