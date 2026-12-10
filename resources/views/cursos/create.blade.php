@extends("layouts.plantilla")



@section("title", "Create")


@section("content")
<div class="container">
    <h3>Bienvenidos a la página Create (Formulario de crear cursos)</h1>

        {{-- El Atributo html action utiliza el metodo route para mandar el contenido de los campos de tipo input
        identificados con el atributo name del html al metodo dataFormCursos del controlador que se encarga de procesar
        los datos y guardarlos en la base de datos por medio del metodo save() --}}
        <form action="{{route('cursos.dataFormCursos')}}" method="POST">
            {{-- Formulario de Cusrsos --}}
            @csrf
            <div class="formInput">
                <label for="in_nombre">Nombre del curso</label>
                {{-- <input type="text" name="in_nombre" id="in_nombre" value="{{ old('in_nombre') }}"
                    placeholder="Nombre del curso" required>
                --}}
                <input type="text" name="in_nombre" id="in_nombre" value="{{ old('in_nombre') }}"
                    placeholder="Nombre del curso">
                @error('in_nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="in_descripcion">Descripcion del curso</label>
                {{-- <textarea name="in_descripcion" id="in_descripcion" rows="5" placeholder="Descripcion del curso"
                    required>{{ old('in_descripcion') }}</textarea> --}}
                <textarea name="in_descripcion" id="in_descripcion" rows="5"
                    placeholder="Descripcion del curso">{{ old('in_descripcion') }}</textarea>
                @error('in_descripcion')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="in_categoria">Categoria del curso</label>
                {{-- <input type="text" name="in_categoria" id="in_categoria" value="{{ old('in_categoria') }}"
                    placeholder="Categoria del curso" required> --}}
                <input type="text" name="in_categoria" id="in_categoria" value="{{ old('in_categoria') }}"
                    placeholder="Categoria del curso">
                @error('in_categoria')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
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
