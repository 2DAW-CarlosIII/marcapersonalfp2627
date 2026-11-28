<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FamiliaProfesionalRequest extends FormRequest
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
     * Siguen la tabla familias_profesionales del ePortfolio. El código debería ser único,
     * pero unique: consulta la base de datos, que llega en el Bloque 6.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/i'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    /** Mensajes propios, por campo y regla. */
    public function messages(): array
    {
        return [
            'codigo.required' => 'El código de la familia profesional es obligatorio.',
            'codigo.max' => 'El código no puede tener más de :max caracteres.',
            'codigo.regex' => 'El código solo puede contener letras, números, guiones y guiones bajos.',
            'nombre.required' => 'El nombre de la familia profesional es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            'descripcion.string' => 'La descripción debe ser un texto.',
        ];
    }

    /** Cómo se llama cada campo en los mensajes que no personalizamos. */
    public function attributes(): array
    {
        return [
            'codigo' => 'código',
            'descripcion' => 'descripción',
        ];
    }
}
