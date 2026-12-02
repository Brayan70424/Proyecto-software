<?php

namespace App\Http\Requests;

use App\Models\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ActualizarPerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la ruta ya exige haber iniciado sesión
    }

    // Se limpian los datos igual que en el registro
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'correo' => Str::lower(trim((string) $this->input('correo'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['bail', 'required', 'string', 'max:100'],
            'correo' => [
                'bail',
                'required',
                'string',
                'max:150',
                'email:rfc',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                // El correo debe ser único (sin distinguir mayúsculas), ignorando el del propio usuario
                function (string $attribute, mixed $value, \Closure $fail) {
                    $existe = Usuario::whereRaw('LOWER(correo) = ?', [$value])
                        ->where('id_usuario', '!=', $this->user()->getAuthIdentifier())
                        ->exists();
                    if ($existe) {
                        $fail('Este correo electrónico ya está registrado.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'El correo electrónico no tiene un formato válido.',
            'correo.regex' => 'El correo electrónico no tiene un formato válido.',
            'correo.max' => 'El correo electrónico no puede superar los 150 caracteres.',
        ];
    }
}
