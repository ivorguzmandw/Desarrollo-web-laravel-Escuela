{{-- Esta vista Blade muestra la página principal del listado de cursos. Extiende la plantilla
general`layouts.plantilla` y reemplaza las secciones `title` y `content`.

El enlace `Crear Cursos` utiliza `route("cursos.create")` para generar la URL de la ruta denominada `cursos.create`.
Dentro del bucle, cada curso se muestra con su propiedad `nombre`. El enlace `Ver Detalles` llama a route("cursos.show",
$curso)`, permitiendo que Laravel incluya automáticamente el identificador del curso en la URL.

Finalmente, `{{ $cursos->links() }}` genera los controles de paginación correspondientes a la colección recibida por la
vista. Las dobles llaves `{{ }}` muestran el resultado en el HTML y Blade las procesa antes de enviar la página al
navegador. --}}
@extends("layouts.plantilla")

@section("title", "Nosotros")

@section('content')
<h1>Nosotros</h1>
<p>Bienvenido a la sección de Nosotros. Aquí encontrarás información sobre nuestra escuela y nuestro equipo.</p>
<p>Nuestra misión es brindar educación de calidad y fomentar el desarrollo personal y profesional de nuestros
	estudiantes.</p>
<p>Contamos con un equipo de profesionales altamente capacitados y comprometidos con la enseñanza.</p>
<p>¡Gracias por visitarnos!</p>

@endsection
