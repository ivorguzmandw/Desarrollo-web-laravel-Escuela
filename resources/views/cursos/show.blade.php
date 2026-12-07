@extends("layouts.plantilla")



@section("title", "Curso: " . (is_object($elcurso) ? $elcurso->nombre : $elcurso))


@section("content")
    <p> Nuestro curso de: <strong>{{ is_object($elcurso) ? $elcurso->nombre : $elcurso }}</strong></p>
    <a href="{{ route("cursos.index") }}"> Página Principal</a>

    <p> Nombre del curso: {{ $elcurso->id }}</p>
    <p> Descripción del curso: {{ $elcurso->descripcion }}</p>
    <p> Categoria del curso: {{ $elcurso->categoria }}</p>


		<a href="{{route('cursos.edit',$elcurso->id)}}">Editar curso</a>
@endsection
 