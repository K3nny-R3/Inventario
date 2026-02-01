<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proveedores = Proveedor::all();
        return view('lista_proveedor', ["proveedores" => $proveedores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('form_proveedor');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $proveedor = new Proveedor();
        $proveedor->nombre = $request->nombre;
        $proveedor->save();

        return redirect()->route("proveedor.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Proveedor $proveedor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $proveedor = Proveedor::find($request->id_proveedor);
        return view('form_proveedor', ["proveedor" => $proveedor]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $proveedor = Proveedor::find($request->id_proveedor);
        $proveedor->nombre = $request->nombre;
        $proveedor->save();
        return redirect()->route("proveedor.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $proveedor = Proveedor::find($request->id_proveedor);
        $proveedor->delete();
        return redirect()->route("proveedor.index");
    }
}
