@extends("layouts.plantilla")



@section("title", "Editar Curso ")


@section("content")

<h1> Pagina editar cursos </h1>
<div class="container">
    <h3>Bienvenidos a la página Edit (Formulario de edicion de cursos)</h1>

        {{-- Formulario de Cusrsos --}}
        {{-- El atributo html action utiliza el metodo route para --}}
        {{-- El metodo route --}}
       {{--  <form action="{{ route('cursos.update', $elcurso->id) }}" method="POST"> --}}
        <form action="{{ route('cursos.update', $elcurso) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="formInput">
                <label for="nombre">Nombre del curso</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $elcurso->nombre) }}"
                    placeholder="Nombre del curso">
                @error('nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="descripcion">Descripción del curso</label>
                <textarea name="descripcion" id="descripcion" rows="5"
                    placeholder="Descripción del curso">{{ old('descripcion', $elcurso->descripcion) }}</textarea>
                @error('descripcion')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="categoria">Categoría del curso</label>
                <input type="text" name="categoria" id="categoria" value="{{ old('categoria', $elcurso->categoria) }}"
                    placeholder="Categoría del curso">
                @error('categoria')
                <div class="text-danger">{{ $message }}</div>
                @enderror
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
        width: 250px;
    }

    .container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>



@endsection
