@extends("layouts.plantilla")



@section("title", "Curso: " . (is_object($elcurso) ? $elcurso->nombre : $elcurso))


@section("content")
<h3>Bienvenidos a la página show (Muetra descripcion del curso)</h1>
    <p> Nuestro curso de: <strong>{{ is_object($elcurso) ? $elcurso->nombre : $elcurso }}</strong></p>
    <a href="{{ route("cursos.index") }}"> Página Principal</a>

    <p> Id del curso: {{ $elcurso->id }}</p>
    <p> Nombre del curso: {{ $elcurso->nombre }}</p>
    <p> Descripción del curso: {{ $elcurso->descripcion }}</p>
    <p> Categoría del curso: {{ $elcurso->categoria }}</p>


    {{-- <a href="{{route('cursos.edit',$elcurso->id)}}">Editar curso</a> --}}
    <a href="{{route('cursos.edit',$elcurso)}}">Editar curso</a>
    <br>
    <br>
    <br>
    {{-- <form action="{{ route('cursos.delete', $elcurso->id) }}" method="POST"> --}}
    <form action="{{ route('cursos.delete', $elcurso) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar Curso</button>
    </form>
@endsection
