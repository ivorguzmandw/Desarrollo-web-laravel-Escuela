{{-- Esta vista Blade muestra la página principal del listado de cursos. Extiende la plantilla general`layouts.plantilla` y reemplaza las secciones `title` y `content`.

El enlace `Crear Cursos` utiliza `route("cursos.create")` para generar la URL de la ruta denominada `cursos.create`.
Dentro del bucle, cada curso se muestra con su propiedad `nombre`. El enlace `Ver Detalles` llama a route("cursos.show", $curso)`, permitiendo que Laravel incluya automáticamente el identificador del curso en la URL.

Finalmente, `{{ $cursos->links() }}` genera los controles de paginación correspondientes a la colección recibida por la
vista. Las dobles llaves `{{ }}` muestran el resultado en el HTML y Blade las procesa antes de enviar la página al
navegador. --}}
@extends("layouts.plantilla")

@section("title", "Index")


@section("content")
    <h1>Bienvenidos a la pàgina Index de cursos</h1>
    {{--
`route(x,y)` es una función auxiliar de Laravel que genera una URL a partir del nombre de una ruta definida en el
archivo de rutas.

Por ejemplo, `{{ route("cursos.create") }}` busca la ruta llamada `cursos.create` y genera su URL dentro de esta
plantilla. La doble llave hace que el resultado se muestre como HTML dentro del atributo `href`.

Cuando se le pasa un modelo, como en `route("cursos.show", $curso)`, Laravel utiliza el identificador del curso parap
generar una URL dinámica, como `/cursos/1`.     --}}
    <a href="{{ route("cursos.create") }}"> Crear Cursos</a>
    <br>
    <br>

    <ul>
        @foreach ($cursos as $curso)
{{-- <li>Id : {{ $curso->id }} ==> <a href="{{ route(" cursos.show", $curso->id) }}"> Ver temario del Curso</a></li>
        --}}
        <li>Id : {{ $curso->id }}
        <li>NOMBRE DEL CURSO : {{ $curso->nombre }} ==> <a href="{{ route("cursos.show", $curso) }}"> Ver detalles
                al curso</a>
{{-- <li>NOMBRE DEL CURSO : {{ $curso->nombre }} ==> <a href="{{ route(" cursos.show", $curso->id) }}"> Ver
                    Inscripciones --}}
            </li>
            <br>
        @endforeach
        {{-- ` links() genera los controles de paginación correspondientes a la colección recibida por la vista. Las dobles	llaves `{{ }}` muestran el resultado en el HTML y Blade las procesa antes de enviar la página alnavegador. --}}
        {{ $cursos->links() }}
    </ul>
@endsection
