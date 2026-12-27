@extends("layouts.plantilla")



@section("title", "Eliminar Curso ")


@section("content")

<h1> Pagina Eliminar cursos </h1>
<div class="container">
    <h3>Bienvenidos a la página Eliminar  curso (Formulario de eliminar curso)</h1>

        {{-- Formulario de Cusrsos --}}
        {{-- El atributo html action utiliza el metodo route para --}}
        {{-- El metodo route --}}
       {{--  <form action="{{ route('cursos.destroy', $curso->id) }}" method="POST"> --}}
        <form action="{{ route('cursos.destroy', $curso) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="formInput">
                <label for="nombre">Nombre del curso</label>
                <input type="text" name="nombre" id="nombre" disabled  value="{{$curso->nombre}}"
                    placeholder="Nombre del curso">
                @error('nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="descripcion">Descripción del curso</label>
                <textarea name="descripcion" id="descripcion" rows="5"
                    placeholder="Descripción del curso" disabled >{{$curso->descripcion }}</textarea>
                @error('descripcion')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="categoria">Categoría del curso</label>
                <input type="text" name="categoria" id="categoria" disabled value="{{$curso->categoria}}"
                    placeholder="Categoría del curso">
                @error('categoria')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-danger">Eliminar Curso</button>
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
        width: 250px;
    }

    .container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>



@endsection
