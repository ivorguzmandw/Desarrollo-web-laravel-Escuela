<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

//? php artisan make:request DataFormCursoRequest
class DataFormCursoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /*
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
    
         ### ¿Qué hace cada parte?

         1. **`$request->validate(...)`** recibe los datos enviados por el formulario y los comprueba.

         2. **El primer arreglo** define las reglas. Por ejemplo, `'in_nombre' => ['required', 'string']` indica que el campo `in_nombre` es obligatorio (`required`) y debe ser texto (`string`). Los nombres deben coincidir con los atributos `name` del formulario.

        3. **El segundo arreglo, `[]`**, sería para escribir mensajes personalizados para reglas concretas. Está vacío porque se siguen usando los mensajes generales de Laravel, como “El campo :attribute es obligatorio”.

        4. **El tercer arreglo** define qué nombre mostrar en esos mensajes:
        - `in_nombre` se muestra como `nombre del curso`.
        - `in_descripcion` se muestra como `descripción del curso`.
        - `in_categoria` se muestra como `categoría del curso`.

        Por eso, si falta el nombre, Laravel sustituye `:attribute` y mostraría **“El campo nombre del curso es obligatorio.”** El campo sigue llamándose `in_nombre` en el formulario y en el controlador; solo cambia su etiqueta en el mensaje.

         Si alguna regla falla, Laravel vuelve al formulario con los errores. Si todas pasan, el resultado validado queda en `$validated`, y puedes seguir usando, por ejemplo, `$validated['in_nombre']`.*/
    public function rules(): array
    {
        return [
          /*   'in_nombre' => 'required|alpha_dash|max:60|min:3', */
            'in_nombre' => 'required|string|max:60|min:3',
            'in_descripcion' => 'required|string|max:100|min:3',
            'in_categoria' => 'required|string|min:3',
        ];
    }
    public function attributes(): array
    {
        //  la funcion attributes() permite personalizar los nombres de los atributos en los mensajes de error de validación. Esto es útil para mostrar nombres más amigables o descriptivos en lugar de los nombres de campo reales del formulario. En este caso, se está personalizando el nombre de los campos `in_nombre`, `in_descripcion` e `in_categoria` para que aparezcan como "Nombre del curso", "Descripción del curso" y "Categoría del curso" respectivamente en los mensajes de error.
        return [ 
            'in_nombre' => 'Nombre del curso',
            'in_descripcion' => 'Descripción del curso',
            'in_categoria' => 'Categoría del curso',
        ];
    }
}
