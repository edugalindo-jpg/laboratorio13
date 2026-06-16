@extends('layouts.main')

@section('contenido')

<h2>Nuevo Producto</h2>

<form action="{{ route('productos.store') }}" method="POST">
    @csrf

    <label>Nombre</label>
    <input type="text" name="nombre" required>
    <br><br>

    <label>Marca</label>
    <input type="text" name="marca">
    <br><br>

    <label>Precio</label>
    <input type="number" step="0.01" name="precio" required>
    <br><br>

    <label>Stock</label>
    <input type="number" name="stock" required>
    <br><br>

    <label>Categoría</label>
    <select name="id_categoria" required>
        <option value="">[ SELECCIONE ]</option>

        @foreach ($categorias as $item)
            <option value="{{ $item->id_categoria }}">
                {{ $item->descripcion }}
            </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Enviar</button>
    <a href="{{ route('productos.index') }}">Regresar</a>
</form>

@endsection