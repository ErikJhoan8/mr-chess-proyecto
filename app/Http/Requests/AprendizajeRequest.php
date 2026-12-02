<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AprendizajeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'modulo'        => 'nullable|string|max:50',
            'temas'         => 'nullable|string|max:100',
            'id_estudiante' => 'nullable|integer|exists:estudiante,id_estudiante',
            'id_empleado'   => 'nullable|integer|exists:empleado,id_empleado',
        ];
    }

    public function messages(): array
    {
        return [
            'id_estudiante.exists' => 'El estudiante seleccionado no existe.',
            'id_empleado.exists'   => 'El empleado seleccionado no existe.',
        ];
    }
}
