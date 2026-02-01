@extends('template.page')
@section('cuerpo')
    <h2>Creación de categoria</h2>

    <form method="post" action="{{ isset($categoria) ? route('categoria.update', $categoria->id_categoria) : route('categoria.store') }}">
        @csrf
        @if(isset($categoria))
        {{ method_field('PUT') }}
        @endif
        <div class="mb-3">
            <label for="nombre" class="form-label" required>Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre"
                value="{{ isset($categoria) ? $categoria->nombre : '' }}">
        </div>
        <button type="submit" class="btn btn-primary">Grabar</button>
    </form>
@endsection