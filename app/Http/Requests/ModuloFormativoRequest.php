<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ModuloFormativoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Siguen la tabla modulos_formativos del ePortfolio. El ciclo formativo es, de momento,
     * su código: en el Bloque 6 será un <select> validado con exists:.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigo_ciclo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/i'],
            'nombre' => ['required', 'string', 'max:255'],
            'codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/i'],
            'horas_totales' => ['required', 'integer', 'min:1', 'max:2000'],
            'curso_escolar' => ['nullable', 'in:PRIMERO,SEGUNDO'],
            'centro' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    /** Mensajes propios, por campo y regla. */
    public function messages(): array
    {
        return [
            'codigo_ciclo.required' => 'El código del ciclo formativo es obligatorio.',
            'codigo_ciclo.max' => 'El código del ciclo formativo no puede tener más de :max caracteres.',
            'codigo_ciclo.regex' => 'El código del ciclo formativo solo puede contener letras, números, guiones y guiones bajos.',
            'nombre.required' => 'El nombre del módulo formativo es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            'codigo.required' => 'El código del módulo formativo es obligatorio.',
            'codigo.max' => 'El código no puede tener más de :max caracteres.',
            'codigo.regex' => 'El código solo puede contener letras, números, guiones y guiones bajos.',
            'horas_totales.required' => 'Las horas totales son obligatorias.',
            'horas_totales.integer' => 'Las horas totales deben ser un número entero.',
            'horas_totales.min' => 'Las horas totales deben ser al menos :min.',
            'horas_totales.max' => 'Las horas totales no pueden superar :max.',
            'curso_escolar.in' => 'El curso debe ser PRIMERO o SEGUNDO.',
            'centro.max' => 'El centro no puede tener más de :max caracteres.',
            'descripcion.string' => 'La descripción debe ser un texto.',
        ];
    }

    /** Cómo se llama cada campo en los mensajes que no personalizamos. */
    public function attributes(): array
    {
        return [
            'codigo_ciclo' => 'ciclo formativo',
            'codigo' => 'código',
            'horas_totales' => 'horas totales',
            'curso_escolar' => 'curso',
            'descripcion' => 'descripción',
        ];
    }
}
