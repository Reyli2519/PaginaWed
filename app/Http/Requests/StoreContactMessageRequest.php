<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreContactMessageRequest extends FormRequest
{
    public const COUNTRY_CODES = [
        '+58' => '🇻🇪 +58 (VE)',
        '+57' => '🇨🇴 +57 (CO)',
        '+1' => '🇺🇸 +1 (US/CA)',
        '+34' => '🇪🇸 +34 (ES)',
        '+52' => '🇲🇽 +52 (MX)',
        '+54' => '🇦🇷 +54 (AR)',
        '+56' => '🇨🇱 +56 (CL)',
        '+51' => '🇵🇪 +51 (PE)',
        '+593' => '🇪🇨 +593 (EC)',
        '+507' => '🇵🇦 +507 (PA)',
        '+506' => '🇨🇷 +506 (CR)',
        '+502' => '🇬🇹 +502 (GT)',
        '+591' => '🇧🇴 +591 (BO)',
        '+595' => '🇵🇾 +595 (PY)',
        '+598' => '🇺🇾 +598 (UY)',
        '+55' => '🇧🇷 +55 (BR)',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $countryCode = trim((string) $this->input('country_code', '+58'));
        $rawPhone = preg_replace('/\D+/', '', (string) $this->input('sender_phone', ''));

        if ($countryCode === '+58' && str_starts_with((string) $rawPhone, '0')) {
            $rawPhone = substr((string) $rawPhone, 1);
        }

        $this->merge([
            'sender_name' => trim((string) $this->input('sender_name', '')),
            'sender_email' => mb_strtolower(trim((string) $this->input('sender_email', ''))),
            'country_code' => $countryCode,
            'sender_phone' => $rawPhone,
            'message' => trim((string) $this->input('message', '')),
        ]);
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\pN\s\.\-\&\',]+$/u'],
            'sender_email' => ['required', 'string', 'email:rfc', 'max:150'],
            'country_code' => ['required', 'string', 'in:' . implode(',', array_keys(self::COUNTRY_CODES))],
            'sender_phone' => ['required', 'string', 'regex:/^[0-9]{7,15}$/'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'system_project_id' => ['nullable', 'integer', 'exists:system_projects,id'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('sender_phone') || $validator->errors()->has('country_code')) {
                return;
            }

            $code = (string) $this->input('country_code');
            $phone = (string) $this->input('sender_phone');

            if ($code === '+58' && ! preg_match('/^(412|414|416|424|426|2[0-9]{2})[0-9]{7}$/', $phone)) {
                $validator->errors()->add(
                    'sender_phone',
                    'Para Venezuela (+58), ingresa un número válido de 10 dígitos sin el 0 inicial (ej. 4244969231) o 11 dígitos con 0 (ej. 04244969231).'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'sender_name.required' => 'Por favor indica tu nombre o empresa.',
            'sender_name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'sender_name.regex' => 'El nombre contiene caracteres no permitidos.',
            'sender_email.required' => 'Por favor ingresa tu correo electrónico.',
            'sender_email.email' => 'Ingresa un correo electrónico válido (ej. nombre@empresa.com).',
            'country_code.required' => 'Selecciona el código de país.',
            'country_code.in' => 'El código de país seleccionado no es válido.',
            'sender_phone.required' => 'Por favor ingresa tu número de WhatsApp o teléfono.',
            'sender_phone.regex' => 'El teléfono debe contener solo números (entre 7 y 15 dígitos).',
            'message.required' => 'Cuéntanos brevemente qué sistema necesitas.',
            'message.min' => 'El mensaje debe tener al menos 10 caracteres para entender mejor tu proyecto.',
            'message.max' => 'El mensaje no puede superar los 3000 caracteres.',
        ];
    }
}
