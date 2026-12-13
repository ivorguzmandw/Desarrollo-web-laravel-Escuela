<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DataFormCursoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas aplicadas antes de ejecutar el controlador.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // required: obligatorio; string: texto; min/max: longitud permitida.
            'nombre' => 'required|string|max:60|min:3',
            'descripcion' => 'required|string|max:150|min:3',
            'categoria' => 'required|string|min:3',
        ];
    }

    public function attributes(): array
    {
        // Estos nombres aparecen en los mensajes de error mostrados al usuario.
        return [
            'nombre' => 'Nombre del curso',
            'descripcion' => 'Descripción del curso',
            'categoria' => 'Categoría del curso',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo :attribute es obligatorio.',
            'nombre.string' => 'El campo :attribute debe ser un texto.',
            'nombre.max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'nombre.min' => 'El campo :attribute debe tener al menos :min caracteres.',

            'descripcion.required' => 'El campo :attribute es obligatorio.',
            'descripcion.string' => 'El campo :attribute debe ser un texto.',
            'descripcion.max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'descripcion.min' => 'El campo :attribute debe tener al menos :min caracteres.',

            'categoria.required' => 'El campo :attribute es obligatorio.',
            'categoria.string' => 'El campo :attribute debe ser un texto.',
            'categoria.min' => 'El campo :attribute debe tener al menos :min caracteres.',
        ];
    }
}
