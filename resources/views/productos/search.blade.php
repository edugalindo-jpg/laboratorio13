@extends('layouts.main')

@section('contenido')

<h2>Consulta de Productos</h2>

<form action="{{ route('productos.search') }}" method="POST">
    @csrf

    <select name="categoria">
        <option value="">[- SELECCIONE -]</option>

        @foreach ($categorias as $item)
            <option value="{{ $item->id_categoria }}">
                {{ $item->descripcion }}
            </option>
        @endforeach
    </select>

    <button type="submit">Buscar</button>
</form>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Marca</th>
            <th>Precio</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($productos as $item)
            <tr>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->categoria }}</td>
                <td>{{ $item->marca }}</td>
                <td>{{ $item->precio }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection