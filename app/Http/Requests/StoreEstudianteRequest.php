<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Datos de persona
            'dni' => [
                'required',
                'string',
                'max:20',
                Rule::unique('personas', 'dni')->whereNull('deleted_at')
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
                Rule::unique('personas', 'email')->whereNull('deleted_at')
            ],

            // Datos propios de estudiante
            'cuenta' => [
                'required',
                'string',
                'max:20',
                Rule::unique('estudiantes', 'cuenta')->whereNull('deleted_at')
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

