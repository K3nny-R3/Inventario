@extends('template.page')
@section('cuerpo')
    <h2>Creación de proveedor</h2>

    <form method="post" action="{{ isset($proveedor) ? route('proveedor.update', $proveedor->id_proveedor) : route('proveedor.store') }}">
        @csrf
        @if(isset($proveedor))
        {{ method_field('PUT') }}
        @endif
        <div class="mb-3">
            <label for="nombre" class="form-label" required>Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre"
                value="{{ isset($proveedor) ? $proveedor->nombre : '' }}">
        </div>
        <button type="submit" class="btn btn-primary">Grabar</button>
    </form>
@endsection