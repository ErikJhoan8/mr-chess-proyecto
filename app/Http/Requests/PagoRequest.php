<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PagoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'fecha_pago'    => 'required|date',
            'monto'         => 'required|numeric|min:0',
            'id_estudiante' => 'nullable|integer|exists:estudiante,id_estudiante',
            'id_empleado'   => 'nullable|integer|exists:empleado,id_empleado',
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_pago.required'  => 'La fecha de pago es obligatoria.',
            'monto.required'       => 'El monto es obligatorio.',
            'monto.numeric'        => 'El monto debe ser un número.',
            'monto.min'            => 'El monto no puede ser negativo.',
            'id_estudiante.exists' => 'El estudiante seleccionado no existe.',
            'id_empleado.exists'   => 'El empleado seleccionado no existe.',
        ];
    }
}
