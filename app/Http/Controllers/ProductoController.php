<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = DB::table('productos')
            ->select('nombre', 'marca', 'precio')
            ->orderBy('nombre', 'asc')
            ->get();

        return view('productos.index', compact('productos'));
    }

    public function list()
    {
        $categorias = DB::table('categorias')
            ->select('id_categoria', 'descripcion')
            ->get();

        $productos = DB::table('productos')
            ->join('categorias', 'productos.id_categoria', '=', 'categorias.id_categoria')
            ->select(
                'productos.nombre',
                'productos.marca',
                'productos.precio',
                'categorias.descripcion as categoria'
            )
            ->orderBy('productos.nombre', 'asc')
            ->get();

        return view('productos.search', compact('categorias', 'productos'));
    }

    public function search(Request $request)
    {
        $categorias = DB::table('categorias')
            ->select('id_categoria', 'descripcion')
            ->get();

        $productos = DB::table('productos')
            ->join('categorias', 'productos.id_categoria', '=', 'categorias.id_categoria')
            ->select(
                'productos.nombre',
                'productos.marca',
                'productos.precio',
                'categorias.descripcion as categoria'
            )
            ->when($request->categoria, function ($query) use ($request) {
                return $query->where('productos.id_categoria', $request->categoria);
            })
            ->orderBy('productos.nombre', 'asc')
            ->get();

        return view('productos.search', compact('categorias', 'productos'));
    }

    public function create()
    {
        $categorias = DB::table('categorias')
            ->select('id_categoria', 'descripcion')
            ->get();

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'marca' => 'nullable',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'id_categoria' => 'required'
        ]);

        DB::table('productos')->insert([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'id_categoria' => $request->id_categoria,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('productos.index');
    }
}