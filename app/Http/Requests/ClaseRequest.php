<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'numero_clase' => 'required|integer|min:1',
            'fecha_clase'  => 'required|date',
            'hora_inicio'  => 'required',
            'hora_fin'     => 'required',
            'tema_clase'   => 'required|string|max:100',
            'reposicion'   => 'nullable|boolean',
            'id_empleado'  => 'nullable|integer|exists:empleado,id_empleado',
        ];
    }

    public function messages(): array
    {
        return [
            'numero_clase.required' => 'El número de clase es obligatorio.',
            'fecha_clase.required'  => 'La fecha es obligatoria.',
            'hora_inicio.required'  => 'La hora de inicio es obligatoria.',
            'hora_fin.required'     => 'La hora de fin es obligatoria.',
            'tema_clase.required'   => 'El tema es obligatorio.',
            'id_empleado.exists'    => 'El empleado seleccionado no existe.',
        ];
    }
}
