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
            'in_descripcion' => 'required|string|max:100|min:3',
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
}
