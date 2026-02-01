<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
USE App\Models\Categoria;
USE App\Models\Proveedor;

class productoController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        $categorias = Categoria::all();
       $proveedores = Proveedor::all(); 
        return view('lista', ["productos" => $productos, "categorias" => $categorias, "proveedores" => $proveedores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
       $categorias = Categoria::all();
       $proveedores = Proveedor::all();
        return view('form', ["categorias" => $categorias, "proveedores" => $proveedores]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'categoria_id' => 'required|exists:categorias,id_categoria',
        'proveedor_id' => 'required|exists:proveedors,id_proveedor',
        ]);
        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->categoria_id = $request->categoria_id;
        $producto->proveedor_id = $request->proveedor_id;
        $producto->save();

        return redirect()->route("producto.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
{
    $producto = Producto::find($request->id_producto);
    $categorias = Categoria::all();
    $proveedores = Proveedor::all();

    return view('form', compact('producto', 'categorias', 'proveedores'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $producto = Producto::find($request->id_producto);
        $producto->nombre = $request->nombre;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->categoria_id = $request->categoria_id;
        $producto->proveedor_id = $request->proveedor_id;
        $producto->save();
        return redirect()->route("producto.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $producto = Producto::find($request->id_producto);
        $producto->delete();
        return redirect()->route("producto.index");
    }

    public function categorias()
    {
        return Categoria::all();
    }

    public function proveedores()
    {
        return Proveedor::all();
    }
}
