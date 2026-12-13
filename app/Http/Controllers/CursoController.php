<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Http\Requests\DataFormCursoRequest;

class CursoController extends Controller
{
    public function index()
    {
        // Los cursos más recientes aparecen primero y la lista se divide en páginas.
        $cursos = Curso::orderBy('id', 'desc')->paginate(10);
        return view('cursos.index', compact('cursos'));
    }

    public function create()
    {
        return view('cursos.create');
    }
    // Laravel ejecuta DataFormCursoRequest antes de entrar al método.
    public function dataFormCursos(DataFormCursoRequest $request)
    {
          
        // forma tradicional de crear un curso    
        $curso = new Curso;
        $curso->nombre = $request->in_nombre;
        $curso->descripcion = $request->in_descripcion;
        $curso->categoria = $request->in_categoria;
        return $request;
        $curso->save();
        return redirect()->route('cursos.show', $curso->id);
        

        
        
    }
    public function show(int $id)
    {
        // findOrFail devuelve un error 404 si el curso no existe.
        $curso = Curso::findOrFail($id);

        return view('cursos.show', ['elcurso' => $curso]);
    }

    public function edit(int $id)
    {
        $elcurso = Curso::findOrFail($id);

        return view('cursos.edit', compact('elcurso'));
    }

    public function update(DataFormCursoRequest $request, int $id)
    {
        
        $curso = Curso::findOrFail($id);
        $curso->nombre = $request->in_nombre;
        $curso->descripcion = $request->in_descripcion;
        $curso->categoria = $request->in_categoria;
        $curso->save();

        return redirect()->route('cursos.show', $curso->id);
    }
}
