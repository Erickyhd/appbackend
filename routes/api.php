<?php

use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\ProductosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Productos
Route::post("/crearProducto" , [ProductosController::class, "crearProducto"]);
Route::get("/listarProductos" , [ProductosController::class, "listarProductos"]);
Route::get("/mostrarProducto/{id}" , [ProductosController::class, "mostrarProducto"]);
Route::put("/actualizarProducto/{id}" , [ProductosController::class, "actualizarProducto"]);
Route::put("/eliminarProducto/{id}" , [ProductosController::class, "eliminarProducto"]);


//Categorias
Route::post("/crearCategoria" , [CategoriasController::class, "crearCategoria"]);
Route::get("/listarCategorias" , [CategoriasController::class, "listarCategorias"]);
Route::get("/mostrarCategoria/{id}" , [CategoriasController::class, "mostrarCategoria"]);
Route::put("/actualizarCategoria/{id}" , [CategoriasController::class, "actualizarCategoria"]);
Route::put("/borrarCategoria/{id}" , [CategoriasController::class, "borrarCategoria"]);

