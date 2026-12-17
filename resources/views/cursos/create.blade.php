@extends("layouts.plantilla")



@section("title", "Create")


@section("content")
<div class="container">
    <h3>Bienvenidos a la página Create (Formulario de crear cursos)</h1>

        <form action="{{ route('cursos.store') }}" method="POST">
            {{-- Formulario de Cusrsos --}}
            @csrf
            <div class="formInput">
                <label for="nombre">Nombre del curso</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}"
                    placeholder="Nombre del curso">
                @error('nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="descripcion">Descripción del curso</label>
                <textarea name="descripcion" id="descripcion" rows="5"
                    placeholder="Descripción del curso">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="formInput">
                <label for="categoria">Categoría del curso</label>
                <input type="text" name="categoria" id="categoria" value="{{ old('categoria') }}"
                    placeholder="Categoría del curso">
                @error('categoria')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Salvar Edición</button>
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
