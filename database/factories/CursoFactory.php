<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Curso;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;// Utilizado para crear un slug que es un termino que se utliza para nombrar la  url relativa de un recurso en los cms, en este caso el curso

/**
 * @extends Factory<Curso>
 */
// Creacion del factory
//? php artisan make:factory CursoFactory --model=Curso
// ? php artisan migrate:fresh --seed
// esta clase define la estructura de los datos que se van a crear en la base de datos, para ello se utiliza el faker que es una libreria que permite crear datos falsos para pruebas, en este caso se crea un curso con un nombre, una descripcion y una categoria
class CursoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // 
    public function definition(): array
    {
        $nombre = $this->faker->sentence(); // Crea una Oracion
        return [
            'nombre'      => $nombre, // Crea una Oracion

            //El metodo Str::slug() es un método de la clase Str que se utiliza para crear un slug a partir de una cadena de texto. Un slug es un término que se utiliza para nombrar la URL relativa de un recurso en los CMS, en este caso el curso. El primer argumento representa el nombre del curso y el segundo argumento representa el carácter que se va a utilizar para separar las palabras en el slug, en este caso se utiliza el guion medio '-' ya que es el carácter que se utiliza en las URLs para separar las palabras. Por ejemplo, si el nombre del curso es 'Curso de Laravel', el slug será 'curso-de-laravel'.
            'slug'        => Str::slug($nombre, '-'),
            'descripcion' => $this->faker->paragraph(), // Crea un parrafo
            'categoria'   => $this->faker->randomElement( // Selecionar en forma aleatorio lo que esta en el Arry
                [
                    'Desarrollador Web',
                    'Diseño web',
                    'Programador'
                ],
            ),
        ];
    }
}
