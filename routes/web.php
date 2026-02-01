<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\ProductoController@index')->name("producto.index");
Route::get('/producto', 'App\Http\Controllers\ProductoController@create')->name("producto.create");
Route::post('/producto', 'App\Http\Controllers\ProductoController@store')->name("producto.store");
Route::get('/producto/edit', 'App\Http\Controllers\ProductoController@edit')->name("producto.edit");
Route::put('/producto/{id_producto}', 'App\Http\Controllers\ProductoController@update')->name("producto.update");
Route::delete('/producto/{id_producto}', 'App\Http\Controllers\ProductoController@destroy')->name("producto.delete");

Route::get('/lista_proveedores', 'App\Http\Controllers\ProveedorController@index')->name("proveedor.index");
Route::get('/proveedor', 'App\Http\Controllers\ProveedorController@create')->name("proveedor.create");
Route::post('/proveedor', 'App\Http\Controllers\ProveedorController@store')->name("proveedor.store");
Route::get('/proveedor/edit', 'App\Http\Controllers\ProveedorController@edit')->name("proveedor.edit");
Route::put('/proveedor/{id_proveedor}', 'App\Http\Controllers\ProveedorController@update')->name("proveedor.update");
Route::delete('/proveedor/{id_proveedor}', 'App\Http\Controllers\ProveedorController@destroy')->name("proveedor.delete");

Route::get('/lista_categorias', 'App\Http\Controllers\CategoriaController@index')->name("categoria.index");
Route::get('/categoria', 'App\Http\Controllers\CategoriaController@create')->name("categoria.create");
Route::post('/categoria', 'App\Http\Controllers\CategoriaController@store')->name("categoria.store");
Route::get('/categoria/edit', 'App\Http\Controllers\CategoriaController@edit')->name("categoria.edit");
Route::put('/categoria/{id_categoria}', 'App\Http\Controllers\CategoriaController@update')->name("categoria.update");
Route::delete('/categoria/{id_categoria}', 'App\Http\Controllers\CategoriaController@destroy')->name("categoria.delete");