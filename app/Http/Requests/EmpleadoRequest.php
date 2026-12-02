<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmpleadoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre_completo' => 'required|string|max:100',
            'rol'             => 'required|string|max:50',
            'telefono'        => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'El nombre es obligatorio.',
            'rol.required'             => 'El rol es obligatorio.',
            'telefono.required'        => 'El teléfono es obligatorio.',
        ];
    }
}
