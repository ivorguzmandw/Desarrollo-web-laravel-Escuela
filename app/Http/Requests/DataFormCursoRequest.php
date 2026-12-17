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
    // Permite definir las reglas de validación para los campos del formulario de creación o edición de un curso. Estas reglas aseguran que los datos enviados por el usuario cumplan con ciertos criterios antes de ser procesados por el controlador.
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
        // Permite personalizar los nombres de los campos en los mensajes de error, haciendo que sean más comprensibles para el usuario final.
        return [
            'nombre' => 'Nombre del curso',
            'descripcion' => 'Descripción del curso',
            'categoria' => 'Categoría del curso',
        ];
    }


    // permite personalizar los mensajes de error para cada regla de validación
    public function messages(): array
    {
        return [
            // funcina para personalizar los mensajes de error para cada regla de validación, proporcionando retroalimentación más clara y específica al usuario sobre los errores en el formulario. ejemplo: 'nombre.required' => 'El campo :attribute es obligatorio.' aqui se utiliza :attribute para referirse al nombre del campo que se está validando, lo que permite que el mensaje sea dinámico y aplicable a diferentes campos sin necesidad de escribir mensajes separados para cada uno. 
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
