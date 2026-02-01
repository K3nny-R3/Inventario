@extends('template.page')
@section('cuerpo')
    <h2>Creación de producto</h2>

    <form method="post" action="{{ isset($producto) ? route('producto.update', $producto->id_producto) : route('producto.store') }}">
        @csrf
        @if(isset($producto))
        {{ method_field('PUT') }}
        @endif
        <div class="mb-3">
            <label for="nombre" class="form-label" required>Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre"
                value="{{ isset($producto) ? $producto->nombre : '' }}">
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label" required>Precio</label>
            <input type="number" min="0" step="0.01" class="form-control" id="precio" name="precio"
                value="{{ isset($producto) ? $producto->precio : '' }}">
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label" required>Stock</label>
            <input type="number" class="form-control" id="stock" name="stock"
                value="{{ isset($producto) ? $producto->stock : '' }}">
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-control" id="categoria" name="categoria_id" required>
            <option value="" disabled selected>-- Seleccione una categoria --</option>
            @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id_categoria }}"
                    {{ isset($producto) && $producto->categoria_id == $categoria->id_categoria ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
            </option>
            @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="proveedor" class="form-label">Proveedor</label>
            <select class="form-control" id="proveedor" name="proveedor_id" required>
            <option value="" disabled selected>-- Seleccione un proveedor --</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{ $proveedor->id_proveedor }}"
                        {{ isset($producto) && $producto->proveedor_id == $proveedor->id_proveedor ? 'selected' : '' }}>
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Grabar</button>
    </form>
@endsection

