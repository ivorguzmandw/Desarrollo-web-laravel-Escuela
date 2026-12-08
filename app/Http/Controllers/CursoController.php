<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{


    /**
     *  Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // El método orderBy() se utiliza para ordenar los resultados de una consulta en la base de datos. En este caso, Curso::orderBy('id', 'desc') ordena los cursos por su campo 'id' en orden descendente (de mayor a menor). Esto significa que los cursos más recientes aparecerán primero en la lista. Luego, el método paginate(10) se utiliza para dividir los resultados en páginas, mostrando 10 cursos por página. Esto es útil para mejorar la experiencia del usuario al navegar por una lista larga de cursos, ya que permite cargar y mostrar solo un subconjunto de resultados a la vez.
        $cursos = Curso::orderBy('id', 'desc')->paginate(10);
        return view('cursos.index', compact('cursos'));
        return $cursos;
        $cursos = Curso::all();
    }


    public function create()
    {
        return view('cursos.create');
    }


    // Por medio de la  variable $request la clase Request se reciben los datos del formulario y el metodo dataFormCursos se utiliza para procesarlos y guardarlos en la base de datos Gracias al objeto Request y el modelo Curso  laravel por medio de su ORM Eloquent realza las operaciones SQL de base de datos tras banbalinas.
    public function dataFormCursos(Request $request)
    {
        return $request; // devuelve todos los datos del formulario 
        $curso = new Curso;
        // return $curso; // devuelve todos los datos del objeto curso antes de poblarlo por medio del modelo 
        $curso->nombre = $request->in_nombre;
        $curso->descripcion = $request->in_descripcion;
        $curso->categoria = $request->in_categoria;
        //$curso->save(); // salva el modelo en la base de datos
        return $curso; // devuelve todos los datos del objeto curso despues de poblarlo por medio del modelo 
        return redirect()->route('cursos.show', $curso->id); // redirecciona a la ruta show del curso creado
    }


    public function show(int $id)
    {
        // el metodo find() busca un registro por su ID en la base de datos y si no lo encuentra, devuelve null.
        // $curso =Curso::find($id);

        // El metodo findOrFail() busca un registro por su ID en la base de datos y si no lo encuentra, lanza una excepción que genera una respuesta de error 404 (Not Found).
        $curso = Curso::findOrFail($id);

        return view('cursos.show', ['elcurso' => $curso]);
        return $curso;
    }



    /* 
     // Para una aplicación Laravel, suele ser más profesional y cómodo usar
     //route model binding cuando la ruta representa un modelo: pero para señirnos a //curso usamos  la variabl $id 
     public function show_binding(Curso $curso)
      {
         return view('cursos.show', ['curso' => $curso]);
      }
    */



    public function edit(int $id)
    {

        /*// El metodo  findOrFail() busca un registro por su ID en la base de datos y si no lo encuentra, lanza una excepción que genera una respuesta de error 404 (Not Found). $curso = Curso::findOrFail($id); */

        // El metodo  findOrFail() busca un registro por su ID en la base de datos y si no lo encuentra, lanza una excepción que genera una respuesta de error 404 (Not Found).
        $elcurso = Curso::findOrFail($id);

        // El metodo compact crea un array asociativo a partir de las variables pasadas como argumentos. En este caso, compact('elcurso') crea un array con la clave 'elcurso' y el valor de la variable $curso. Esto permite pasar los datos del curso a la vista 'cursos.edit' de manera más concisa y legible.  
        return view('cursos.edit', compact('elcurso'));
        return view('cursos.edit', ['elcurso' => $curso]);
        return $curso;
    }

    public function update(Request $request, int $id)
    {
        $curso = Curso::findOrFail($id);
        //$curso= Curso::$encrypter->decrypt($id);
        $curso->nombre = $request->in_nombre;
        $curso->descripcion = $request->in_descripcion;
        $curso->categoria = $request->in_categoria;
        $curso->save(); // salva el modelo en la base de datos
        return redirect()->route('cursos.show', $curso->id); // redirecciona a la ruta show del curso Modificdo
        return $curso; // devuelve todos los datos del objeto curso despues de poblarlo por medio del modelo 
        return $request->all(); // devuelve todos los datos del formulario 
        return $curso; // devuelve todos los datos del formulario 

    }
}
