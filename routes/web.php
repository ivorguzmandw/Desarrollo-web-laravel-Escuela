<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

// Aqui se define la ruta para la página de inicio, que utiliza el controlador HomeController. Cuando un usuario accede a la raíz del sitio web ('/'), se invoca el método  __invoke() Simplifica rutas con una única acción: HomeController, que su unica funciòn es devolver la vista 'welcome' que laravel por defecto crea en la carpeta 'resources/views'. Nota: Esta ruta es útil para mostrar una página de bienvenida o información general a los usuarios que visitan la aplicación..
Route::get('/', HomeController::class)->name('home');


// Aqui como la vista no  interactua con base de datos no se coloca ruta de controlador, sino que se define directamente la ruta para la página 'nosotros', que devuelve la vista 'cursos.nosotros'. Cuando un usuario accede a la ruta '/nosotros', se muestra la vista correspondiente sin necesidad de pasar por un controlador. Esta ruta es útil para mostrar información estática sobre la empresa, el equipo o cualquier otro contenido relevante para los usuarios que visitan la aplicación.
Route::view('nosotros', 'cursos.nosotros')->name('cursos.nosotros');


// Ruta para la página de inicio que esta ereperesentado por el metodo home del controlador HomeController. Cuando se accede a la ruta '/home', se invoca el método home() del HomeController, que devuelve la vista 'home'welcome que laravel por defecto crea en la carpeta 'resources/views'. Esta ruta es útil para mostrar una página de bienvenida o información general a los usuarios que visitan la aplicación.
Route::get('/home', [HomeController::class, 'home']);


/* 
Route::get('cursos', [CursoController::class, 'index']);

Route::get('cursos/create',[CursoController::class,'create']);

Route::get('cursos/{curso}',[CursoController::class,'show']); 
*/



// group ()  Es un método que permite agrupar varias rutas bajo un mismo controlador, lo que facilita la organización y el mantenimiento del código. Al usar Route::controller(), se puede definir un conjunto de rutas que comparten el mismo controlador, evitando la repetición de la referencia al controlador en cada ruta individual. Esto 1igo sea más limpio y legible.
Route::controller(CursoController::class)->group(function () {

    // El método get en Laravel se utiliza para obtener datos del servidor. En este caso, la ruta Route::get('cursos', 'index') define una ruta que acepta solicitudes HTTP GET para mostrar una lista de cursos paginada, ordenada por ID en orden descendente. Cuando se accede a esta ruta, se invoca el método index() del CursoController, que generalmente devuelve una vista con la lista de cursos obtenida de la base de datos. Esta ruta es útil para permitir a los usuarios ver una lista de cursos existentes en la aplicación.
    Route::get('cursos', 'index')->name('cursos.index');



    // El método get en Laravel se utiliza para obtener datos del servidor. En este caso, la ruta Route::get('cursos/create', 'create') define una ruta que acepta solicitudes HTTP GET para mostrar un formulario de creación de un nuevo curso. Cuando se accede a esta ruta, se invoca el método create() del CursoController, que generalmente devuelve una vista con un formulario vacío para ingresar los datos del nuevo curso. Esta ruta es útil para permitir a los usuarios agregar nuevos cursos a la aplicación.
    Route::get('cursos/create', 'create')->name('cursos.create');



    // El método post en Laravel se utiliza para enviar datos al servidor. En este caso, la ruta Route::post('cursos', 'store') define una ruta que acepta solicitudes HTTP POST para almacenar un nuevo curso en la base de datos. Cuando se envía una solicitud POST a esta ruta, se invoca el método store() del CursoController, que generalmente procesa los datos enviados desde un formulario y crea un nuevo registro en la base de datos. Esta ruta es útil para permitir a los usuarios agregar nuevos cursos a la aplicación.
    Route::post('cursos', 'store')->name('cursos.store');



    /*
    // Este metodo utiliza el binding de rutas de laravel, que es una funcionalidad que permite inyectar automáticamente un modelo en una ruta basada en su ID. En este caso, la ruta Route::get('cursos/{curso}', 'show_binding') define una ruta que acepta solicitudes HTTP GET para mostrar los detalles de un curso específico identificado por su ID. Cuando se accede a esta ruta, se invoca el método show_binding() del CursoController, que recibe como parámetro un objeto del modelo Curso correspondiente al ID proporcionado en la URL. Esta ruta es útil para permitir a los usuarios ver la información detallada de un curso existente en la aplicación.
    Route::get('cursos/{curso}', 'show_binding')->name('cursos.show');
     */



    //  El metodo get  en Laravel se utiliza para obtener datos del servidor. En este caso, la ruta Route::get('cursos/{id}', 'show') define una ruta que acepta solicitudes HTTP GET para mostrar los detalles de un curso específico identificado por su ID. Cuando se accede a esta ruta, se invoca el método show() del CursoController, que generalmente devuelve una vista con la información detallada del curso correspondiente. Esta ruta es útil para permitir a los usuarios ver la información detallada de un curso existente en la aplicación.
    /* Route::get('cursos/{id}', 'show')->name('cursos.show'); */
    Route::get('cursos/{curso}', 'show')->name('cursos.show');




    // El metodo get en laravel se utiliza para obtener datos del servidor. En este caso, la ruta Route::get('cursos/{id}/edit', 'edit') define una ruta que acepta solicitudes HTTP GET para mostrar un formulario de edición de un curso específico identificado por su ID. Cuando se accede a esta ruta, se invoca el método edit() del CursoController, que generalmente devuelve una vista con un formulario prellenado con los datos del curso correspondiente. Esta ruta es útil para permitir a los usuarios modificar la información de cursos existentes en la aplicación.
    /* Route::get('cursos/{id}/edit', 'edit')->name('cursos.edit'); */
    Route::get('cursos/{curso}/edit', 'edit')->name('cursos.edit');




    // El metodo put en laravel se utiliza para actualizar un recurso existente en el servidor. En este caso, la ruta Route::put('cursos/{id}/', 'update') define una ruta que acepta solicitudes HTTP PUT para actualizar un curso específico identificado por su ID en la base de datos. Cuando se envía una solicitud PUT a esta ruta, se invoca el método update() del CursoController, que se encarga de procesar los datos enviados y actualizar el curso correspondiente en la base de datos. Esta ruta es útil para manejar la lógica de actualización de cursos en la aplicación. En este caso como se menciona  la ctualización en la base de datos. 
    /* Route::put('cursos/{id}', 'update')->name('cursos.update'); */
    Route::put('cursos/{curso}', 'update')->name('cursos.update');

 


    // El metodo get en laravel se utiliza para obtener datos del servidor. En este caso, la ruta Route::get('cursos/{id}/delete', 'delete') define una ruta que acepta solicitudes HTTP GET para mostrar un formulario de confirmación de eliminación de un curso específico identificado por su ID. Cuando se accede a esta ruta, se invoca el método delete() del CursoController, que generalmente devuelve una vista con un formulario que solicita al usuario confirmar la eliminación del curso correspondiente. Esta ruta es útil para permitir a los usuarios eliminar cursos existentes en la aplicación.
    /* Route::get('cursos/{id}/delete', 'delete')->name('cursos.delete'); */
    Route::get('cursos/{curso}/delete', 'delete')->name('cursos.delete');




    // El metodo delete en laravel se utiliza para eliminar un recurso existente en el servidor. En este caso, la ruta Route::delete('cursos/{id}/delete', 'destroy') define una ruta que acepta solicitudes HTTP DELETE para eliminar un curso específico  de la base de datos. Cuando se envía una solicitud DELETE a esta ruta, se invoca el método destroy()  del CursoController, que se encarga de eliminar el curso correspondiente de la base de datos. Esta ruta es útil para manejar la lógica de eliminación de cursos en la aplicación.
    /*     Route::delete('cursos/{id}/delete', 'destroy')->name('cursos.destroy'); */
    Route::delete('cursos/{curso}/delete', 'destroy')->name('cursos.destroy');


});
