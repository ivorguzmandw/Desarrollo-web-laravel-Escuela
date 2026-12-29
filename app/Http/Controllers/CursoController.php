<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Http\Requests\DataFormCursoRequest;

class CursoController extends Controller
{

    // Este metodo se encarga de mostrar una lista de cursos paginada, ordenada por ID en orden descendente. Cuando se invoca este método, primero obtiene los cursos de la base de datos utilizando el modelo Curso y el método orderBy() que es un metodo que se encuentra en el modelo para ordenar los resultados por ID en orden descendente. Luego, utiliza el método paginate() que se encuentra en el modelo para dividir la lista de cursos en páginas, mostrando 10 cursos por página. Finalmente, devuelve la vista 'cursos.index' y pasa la lista de cursos a la vista utilizando la función compact(). Esta funcionalidad es útil para permitir a los usuarios ver una lista de cursos existentes en la aplicación.
    public function index()
    {
        // Los cursos más recientes aparecen primero y la lista se divide en páginas.
        $cursos = Curso::orderBy('id', 'desc')->paginate(10);
        return view('cursos.index', compact('cursos'));
    }


    // Este metodo se encarga de mostrar un formulario para crear un nuevo curso. Cuando se invoca este método, simplemente devuelve la vista 'cursos.create', que contiene el formulario para ingresar los datos del nuevo curso. Esta funcionalidad es útil para permitir a los usuarios agregar nuevos cursos a la aplicación.
    public function create()
    {
        return view('cursos.create');
    }


    // Este metodo se encarga de almacenar un nuevo curso en la base de datos. Cuando se invoca este método, primero valida los datos enviados desde el formulario utilizando la clase DataFormCursoRequest que es importada de App\Http\Requests, y contiene las reglas de validación definidas para los campos del formulario. Luego, crea un nuevo registro en la tabla de cursos utilizando el método create() del modelo Curso, pasandole los  datos validados como argumento. Finalmente, redirige al usuario a la vista del curso recién creado utilizando la ruta 'cursos.show' y pasando el ID del curso como parámetro. Esta funcionalidad es útil para permitir a los usuarios agregar nuevos cursos a la aplicación.
    public function store(DataFormCursoRequest $request)
    {
        $curso = Curso::create($request->all());
        return redirect()->route('cursos.show', $curso->id);
    }

    // Este metodo se encarga de mostrar los detalles de un curso específico identificado por su ID. Cuando se invoca este método, primero busca el curso correspondiente utilizando el método findOrFail(), que devuelve un error 404 si el curso no existe. Luego, devuelve la vista 'cursos.show' y pasa el objeto del curso a la vista utilizando un array asociativo con la clave 'elcurso'. (Se podria usar la funcion compact(), pero se esta trabajabdo con  un array asociativo por motivos de aprendizaje y asi comparar las dos formas de realizar esta opreracion). Esta funcionalidad es útil para permitir a los usuarios ver la información detallada de un curso exist   ente en la aplicación.
    /*  public function show(int $id) */
    public function show(Curso $curso)
    {
        //public function show(int $id)
        // findOrFail devuelve un error 404 si el curso no existe.
        // $curso = Curso::findOrFail($id);
        // return  $curso;
        return view('cursos.show', ['elcurso' => $curso]);
    }


    // Este metodo se encarga de mostrar un formulario de edición para un curso específico identificado por su ID. Cuando se invoca este método, primero busca el curso correspondiente utilizando el método findOrFail(), que devuelve un error 404 si el curso no existe. Luego, devuelve la vista 'cursos.edit' Luego, llama al método edit() que es heredado de Illuminate\Database\Eloquent\Model de Laravel, y su funciion es actualizar los datos del curso con los valores validados del formulario. Finalmente, redirige al usuario a la vista del curso actualizado utilizando la ruta 'cursos.show'. Esta funcionalidad es útil para permitir a los usuarios modificar la información de cursos existentes en la aplicación. Se utiliza la funcion compact() que es de PHP y su labor  es crear un array asociativo a partir de las variables pasadas como argumentos. En este caso, compact('elcurso') crea un array con una clave 'elcurso' y su valor correspondiente, que es el objeto del curso obtenido de la base de datos. Este array se pasa a la vista 'cursos.edit', lo que permite que la vista acceda a los datos del curso para mostrarlos en el formulario de edición.
    /*  public function edit(int $id) */
    public function edit(Curso $curso)
    {
        // $elcurso = Curso::findOrFail($id);
        //  return view('cursos.edit', compact('elcurso'));
        $elcurso = $curso;
        return view('cursos.edit', compact('elcurso'));
    }


    // Este metodo se encarga de actualizar un curso específico identificado por su ID en la base de datos. Cuando se invoca este método, primero busca el curso correspondiente utilizando el método findOrFail(), que devuelve un error 404 si el curso no existe. Luego, llama al método update() que es heredado de Illuminate\Database\Eloquent\Model de Laravel, y su funciion es actualizar los datos del curso con los valores validados del formulario. Finalmente, redirige al usuario a la vista del curso actualizado utilizando la ruta 'cursos.show'. Esta funcionalidad es útil para permitir a los usuarios modificar la información de cursos existentes en la aplicación.
    /* public function update(DataFormCursoRequest $request, int $id) */
    public function update(DataFormCursoRequest $request, Curso $curso)
    {
        /* 
        $curso = Curso::findOrFail($id);
        $curso->update($request->validated());
        return redirect()->route('cursos.show', $curso->id);
        */

        $curso->update($request->validated());
        return redirect()->route('cursos.show', $curso);
    }
  
    // Este metodo se encarga de eliminar un curso específico identificado por su ID en la base de datos. Cuando se invoca este método, primero busca el curso correspondiente utilizando el método findOrFail(), que devuelve un error 404 si el curso no existe. Luego, llama al método delete(). Este metodo El método delete() es heredado de Illuminate\Database\Eloquent\Model de Laravel  , se encuentra  para eliminar el curso de la base de datos. Finalmente, redirige al usuario a la lista de cursos utilizando la ruta 'cursos.index'. Esta funcionalidad es útil para permitir a los usuarios eliminar cursos existentes en la aplicación.
    public function delete(Curso $curso)
    {
        return view('cursos.delete', compact('curso'));
    }


    // El metodo destroy() es el encargado de eliminar un curso específico identificado por su ID en la base de datos. Cuando se invoca este método, primero busca el curso correspondiente utilizando el método findOrFail(), que devuelve un error 404 si el curso no existe. Luego, llama al método delete() que es heredado de Illuminate\Database\Eloquent\Model de Laravel, y su función es eliminar el curso de la base de datos. Finalmente, redirige al usuario a la lista de cursos utilizando la ruta 'cursos.index'. Esta funcionalidad es útil para permitir a los usuarios eliminar cursos existentes en la aplicación.
    public function destroy(Curso $curso)
    {
        $curso->delete();
        return redirect()->route('cursos.index');
    }
}
