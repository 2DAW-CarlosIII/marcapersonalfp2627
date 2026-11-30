<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CicloFormativoRequest extends FormRequest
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
     * Siguen la tabla ciclos_formativos del ePortfolio. La familia profesional es, de momento,
     * su código: en el Bloque 6 será un <select> validado con exists:.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigo_familia' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/i'],
            'grado' => ['required', 'in:basico,medio,superior'],
            'codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/i'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    /** Mensajes propios, por campo y regla. */
    public function messages(): array
    {
        return [
            'codigo_familia.required' => 'El código de la familia profesional es obligatorio.',
            'codigo_familia.max' => 'El código de la familia profesional no puede tener más de :max caracteres.',
            'codigo_familia.regex' => 'El código de la familia profesional solo puede contener letras, números, guiones y guiones bajos.',
            'grado.required' => 'El grado es obligatorio.',
            'grado.in' => 'El grado debe ser básico, medio o superior.',
            'codigo.required' => 'El código del ciclo formativo es obligatorio.',
            'codigo.max' => 'El código no puede tener más de :max caracteres.',
            'codigo.regex' => 'El código solo puede contener letras, números, guiones y guiones bajos.',
            'nombre.required' => 'El nombre del ciclo formativo es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            'descripcion.string' => 'La descripción debe ser un texto.',
        ];
    }

    /** Cómo se llama cada campo en los mensajes que no personalizamos. */
    public function attributes(): array
    {
        return [
            'codigo_familia' => 'familia profesional',
            'codigo' => 'código',
            'descripcion' => 'descripción',
        ];
    }
}
