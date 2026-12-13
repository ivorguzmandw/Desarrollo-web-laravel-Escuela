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
            <input type="hidden" name="_method" value="PUT"> {{--@method('PUT')  Com HTML Nativo --}}
            <input type="hidden" name="_token" value="{{ csrf_token() }}">{{-- @csrf Com HTML Nativo --}}
            {{-- @csrf
            @method('PUT') --}}
            <div class="formInput">
                <label for="nombre">Nombre del curso</label>
                <input type="text" name="in_nombre" id="id_nombre" value="{{ old('in_nombre', $elcurso->nombre)}}"
                    placeholder="Nombre del curso">
                @error('in_nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="descripcion">Descripción del curso</label>
                <textarea name="in_descripcion" id="id_descripcion" rows="5"
                {{-- El metodo old()  --}}
                    placeholder="Descripción del curso">{{ old('in_descripcion', $elcurso->in_descripcion)}}</textarea>
                @error('in_descripcion')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="categoria">Categoría del curso</label>
                <input type="text" name="in_categoria" id="id_categoria" value="{{old('in_categoria', $elcurso->in_categoria)}}"
                    placeholder="Categoría del curso">
                @error('in_categoria')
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
