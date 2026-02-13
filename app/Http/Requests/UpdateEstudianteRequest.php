<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $estudianteId = $this->route('estudiante'); // El ID del estudiante que estamos editando
        $estudiante = $this->route('estudiante'); // Esto trae el modelo Estudiante
        $personaId = $estudiante->id_persona;     // ID de la persona asociada

        return [
            // Datos de la persona asociada
            'dni' => [
                'required',
                'string',
                'max:20',
                Rule::unique('personas', 'dni')
                    ->ignore($personaId)
                    ->whereNull('deleted_at')
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'sexo' => ['required', 'in:M,F'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('personas', 'email')
                    ->ignore($personaId)
                    ->whereNull('deleted_at')
            ],

            // Datos propios del estudiante
            'cuenta' => [
                'required',
                'string',
                'max:20',
                Rule::unique('estudiantes', 'cuenta')
                    ->ignore($estudianteId)
                    ->whereNull('deleted_at')
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'dni' => 'DNI',
            'nombre' => 'nombre',
            'apellido' => 'apellido',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'sexo' => 'sexo',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
            'cuenta' => 'cuenta del estudiante',
        ];
    }
}
