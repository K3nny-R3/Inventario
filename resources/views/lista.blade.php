@extends('template.page')
@section('cuerpo')
    <h1>Listado de productos</h1>
    <a type="button" href="{{ route('producto.create', 'id_producto=0') }}" class="btn btn-primary">Nuevo</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col">Cod.</th>
                <th scope="col">Nombre</th>
                <th scope="col">Precio</th>
                <th scope="col">Stock</th>
                <th scope="col">Categoria</th>
                <th scope="col">Proveedor</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <th>
                        <a href="{{ route('producto.edit', 'id_producto=' . $producto->id_producto) }}" type="button"
                            class="btn btn-primary">Editar</a>
                        <form method="post" action="{{ route('producto.delete', $producto->id_producto) }}">
                            @csrf
                            {{ method_field('DELETE') }}
                            {{-- <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}"> --}}
                            <button type="submit"class="btn  btn-danger">Eliminar</button>
                        </form>
                    </th>
                    <th scope="row">{{ $producto->id_producto }}</th>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->precio }}</td>
                    <td>{{ $producto->stock}}</td>
                    <td>{{ $categorias->where('id_categoria', $producto->categoria_id)->first()->nombre}}</td>
                    <td>{{ $proveedores->where('id_proveedor', $producto->proveedor_id)->first()->nombre}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection