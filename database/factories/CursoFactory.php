<?php declare(strict_types=1);

namespace Database\Factories;

use App\Models\Curso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Curso>
 */
// Creacion del factory
//? php artisan make:factory CursoFactory --model=Curso
class CursoFactory extends Factory
    {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
        {
        return [
            'nombre'      => $this->faker->sentence(),// Crea una Oracion
            'descripcion' => $this->faker->paragraph(),// Crea un parrafo
            'categoria'   => $this->faker->randomElement(// Selecionar en forma aleatorio lo queesta en el Arry
                [
                    'Desarrollador Web',
                    'Diseño web',
                    'Programador'
                ],
            ),
        ];
        }
    }
