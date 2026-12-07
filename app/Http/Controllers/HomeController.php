<?php declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
    {

    // El método __invoke() en un controlador de Laravel permite que el controlador sea invocado como una función. Esto significa que cuando se define una ruta que apunta a este controlador, se puede llamar directamente al controlador sin especificar un método. En este caso, el método __invoke() devuelve la vista 'welcome', que es la página de bienvenida predeterminada de Laravel. Esta funcionalidad es útil para controladores que solo necesitan manejar una acción específica, simplificando la definición de rutas y mejorando la legibilidad del código.
    public function __invoke()
        {
        return view('welcome');
        }


        // El método home() en el HomeController de Laravel es responsable de manejar las solicitudes a la ruta '/home'. Cuando un usuario accede a esta ruta, el método home() se invoca y devuelve la vista 'home', que generalmente contiene contenido específico para la página de inicio de la aplicación. Esta vista puede incluir información relevante para los usuarios, como un panel de control, enlaces a otras secciones del sitio o cualquier otro contenido que se desee mostrar en la página principal después de que el usuario haya iniciado sesión o accedido a la aplicación.
    public function home()
        {
        return view('home');
        }
    }


