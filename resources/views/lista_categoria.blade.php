@extends('template.page')
@section('cuerpo')
    <h1>Listado de categorias</h1>
    <a type="button" href="{{ route('categoria.create', 'id_categoria=0') }}" class="btn btn-primary">Nuevo</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col">Cod.</th>
                <th scope="col">Nombre</th>

            </tr>
        </thead>

        <tbody>
            @foreach ($categorias as $categoria)
                <tr>
                    <th>
                        <a href="{{ route('categoria.edit', 'id_categoria=' . $categoria->id_categoria) }}" type="button"
                            class="btn btn-primary">Editar</a>
                        <form method="post" action="{{ route('categoria.delete', $categoria->id_categoria) }}">
                            @csrf
                            {{ method_field('DELETE') }}
                            {{-- <input type="hidden" name="id_categoria" value="{{ $categoria->id_categoria}}"> --}}
                            <button type="submit"class="btn  btn-danger">Eliminar</button>
                        </form>
                    </th>
                    <th scope="row">{{ $categoria->id_categoria }}</th>
                    <td>{{ $categoria->nombre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection