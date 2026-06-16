@extends('layouts.main')

@section('contenido')

<h2>Lista de Productos</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Precio</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($productos as $item)
            <tr>
                <td>{{ $item->nombre }}</td>
                <td>{{ $item->marca }}</td>
                <td>{{ $item->precio }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection