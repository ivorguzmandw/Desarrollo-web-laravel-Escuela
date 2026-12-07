<?php declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Curso;

class DatabaseSeeder extends Seeder
    {
    use WithoutModelEvents;

    /**
     * Archivo principal de los seeders que se jecuta desde la consola
     * el metodo run llama a los  demas seeders
     */
    public function run(): void
        {
        // User::factory(10)->create();

        /*   User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        */

        // $this->call(CursoSeeder::class); // Llamando a cursoSedeer


        
        //  php artisan migrate:fresh  --seed
        //? ##### Poblacion de tabla de datos curso de forma automatica con los Factory
        Curso::factory(50)->create();



        //php artisan migrate:fresh  --seed
        // ? Poblando  de tabla de datos  con 10 Usaurios al azar(randon)
        User::factory(10)->create();



        }
    }
