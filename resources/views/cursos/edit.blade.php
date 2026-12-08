@extends("layouts.plantilla")



@section("title", "Editar Curso ")


@section("content")

<h1> Pagina editar cursos </h1>
<div class="container">
    <h3>Bienvenidos a la página Edit (Formulario de edicion de cursos)</h1>

        {{-- Formulario de Cusrsos --}}
        {{-- El atributo html action utiliza el metodo route para --}}
        {{-- El metodo route --}}
        <form action="{{route("cursos.update",$elcurso->id)}}"method="POST">
            <input type="hidden" name="_method" value="PUT"> {{-- Com HTML Nativo --}}
            <input type="hidden" name="_token" value="{{ csrf_token() }}">{{-- Com HTML Nativo --}}
            {{-- @csrf
            @method('PUT') --}}
            <div class="formInput">
                <label for="nombre">Nombre del curso</label>
                <input type="text" name="in_nombre" id="id_nombre" value="{{$elcurso->nombre}}"
                    placeholder="Nombre del curso">
            </div>
            <div class="formInput">
                <label for="descripcion">Descripcion del curso</label>
                <textarea name="in_descripcion" id="id_descripcion" rows="5"
                    placeholder="Descripcion del curso">{{$elcurso->descripcion}}</textarea>
            </div>
            <div class="formInput">
                <label for="categoria">Categoria del curso</label>
                <input type="text" name="in_categoria" id="id_categoria" value="{{$elcurso->categoria}}"
                    placeholder="Categoria del curso">
            </div>
            <button type="submit" class="btn btn-primary">Editar Curso</button>
        </form>
</div>
<style>
    .formInput {
        display: flex;
        flex-direction: column;
        width: 450px;
        margin-bottom: 10px;
    }

    .formInput label {
        font-weight: bold;
        margin-bottom: 5px;
        width: 200px;
    }

    .container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>



@endsection
