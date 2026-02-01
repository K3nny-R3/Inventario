@extends('template.page')
@section('cuerpo')
    <h1>Listado de proveedores</h1>
    <a type="button" href="{{ route('proveedor.create', 'id_proveedor=0') }}" class="btn btn-primary">Nuevo</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col">Cod.</th>
                <th scope="col">Nombre</th>

            </tr>
        </thead>

        <tbody>
            @foreach ($proveedores as $proveedor)
                <tr>
                    <th>
                        <a href="{{ route('proveedor.edit', 'id_proveedor=' . $proveedor->id_proveedor) }}" type="button"
                            class="btn btn-primary">Editar</a>
                        <form method="post" action="{{ route('proveedor.delete', $proveedor->id_proveedor) }}">
                            @csrf
                            {{ method_field('DELETE') }}
                            {{-- <input type="hidden" name="id_proveedor" value="{{ $proveedor->id_proveedor }}"> --}}
                            <button type="submit"class="btn  btn-danger">Eliminar</button>
                        </form>
                    </th>
                    <th scope="row">{{ $proveedor->id_proveedor }}</th>
                    <td>{{ $proveedor->nombre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection