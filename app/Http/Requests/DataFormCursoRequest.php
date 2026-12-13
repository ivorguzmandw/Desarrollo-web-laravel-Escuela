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
            'in_nombre' => 'required|string|max:60|min:3',
            'in_descripcion' => 'required|string|max:150|min:3',
            'in_categoria' => 'required|string|min:3',
        ];
    }

    public function attributes(): array
    {
        // Estos nombres aparecen en los mensajes de error mostrados al usuario.
        return [
            'in_nombre' => 'Nombre del curso',
            'in_descripcion' => 'Descripción del curso',
            'in_categoria' => 'Categoría del curso',
        ];
    }

    // El metodo messages() se Utiza para personalizar los mensajes de error que se muestran al usuario cuando la validación falla. Esto permite proporcionar explicacion más clara y específica sobre los errores de validación en los campos del formulario.
    public function messages()
    {
        return [
            'in_nombre.required' => 'El campo :attribute es obligatorio no debe estar vacio.',
            'in_nombre.string' => 'El campo :attribute debe ser un texto.',
            'in_nombre.max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'in_nombre.min' => 'El campo :attribute debe tener al menos :min caracteres.',

            'in_descripcion.required' => 'El campo :attribute es obligatorio no debe estar vacio..',
            'in_descripcion.string' => 'El campo :attribute debe ser un texto.',
            'in_descripcion.max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'in_descripcion.min' => 'El campo :attribute debe tener al menos :min caracteres.',

            'in_categoria.required' => 'El campo :attribute es obligatorio no debe estar vacio..',
            'in_categoria.string' => 'El campo :attribute debe ser un texto.',
            'in_categoria.min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'in_categoria.max' => 'El campo :attribute no puede tener más de :max caracteres.',

        ];
    }
}
