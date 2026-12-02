<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstudianteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre_completo'  => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'usuario_lichess'  => 'required|string|max:50',
            'telefono'         => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required'  => 'El nombre es obligatorio.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date'     => 'Ingresa una fecha válida.',
            'usuario_lichess.required'  => 'El usuario de Lichess es obligatorio.',
            'telefono.required'         => 'El teléfono es obligatorio.',
        ];
    }
}
