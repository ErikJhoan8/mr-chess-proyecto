<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AsistenciaTareaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'asistencia'    => 'required|boolean',
            'tarea'         => 'required|boolean',
            'id_estudiante' => 'nullable|integer|exists:estudiante,id_estudiante',
            'id_clase'      => 'nullable|integer|exists:clase,id_clase',
        ];
    }

    public function messages(): array
    {
        return [
            'asistencia.required'  => 'La asistencia es obligatoria.',
            'tarea.required'       => 'El campo tarea es obligatorio.',
            'id_estudiante.exists' => 'El estudiante seleccionado no existe.',
            'id_clase.exists'      => 'La clase seleccionada no existe.',
        ];
    }
}
