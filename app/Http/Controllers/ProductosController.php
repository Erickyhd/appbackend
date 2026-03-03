<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProductosController extends Controller
{
    /**
     * Listar todos los productos activos
     */
    public function listarProductos(): JsonResponse
    {
        try {
            $productos = Productos::where('estado', 1)->get();

            if ($productos->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron productos',
                    'data' => []
                ], 200);
            }

            return response()->json($productos, 200);
        } catch (Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los productos',
                'error' => config('app.debug') ? $th->getMessage() : null
            ], 500);
        }
    }

    /**
     * Crear un nuevo producto
     */
    public function crearProducto(Request $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'codigo' => 'nullable|string|max:50',
                'precio' => 'required|numeric|min:0',
                'stock'  => 'required|integer|min:0',
            ]);

            $producto = Productos::create($validated);

            DB::commit();

            return response()->json($producto, 200);
        } catch (Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear el producto',
                'error' => config('app.debug') ? $th->getMessage() : null
            ], 500);
        }
    }

    /**
     * Actualizar un producto
     */
    public function actualizarProducto(Request $request, int $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:255',
                'codigo' => 'sometimes|string|max:50',
                'precio' => 'sometimes|numeric|min:0',
                'stock'  => 'sometimes|integer|min:0',
            ]);

            $producto = Productos::where('id', $id)->where('estado', 1)->first();

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado o inactivo'
                ], 404);
            }

            $producto->update($validated);

            DB::commit();

            return response()->json($producto, 200);
        } catch (Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el producto',
                'error' => config('app.debug') ? $th->getMessage() : null
            ], 500);
        }
    }

    /**
     * Eliminar (soft delete) un producto
     */
    public function eliminarProducto(int $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $producto = Productos::where('id', $id)->where('estado', 1)->first();

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado o ya eliminado'
                ], 404);
            }

            // Soft delete
            $producto->update(['estado' => 0]);

            DB::commit();

            return response()->json($producto, 200);
        } catch (Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el producto',
                'error' => config('app.debug') ? $th->getMessage() : null
            ], 500);
        }
    }

    /**
     * Mostrar un producto específico
     */
    public function mostrarProducto(int $id): JsonResponse
    {
        try {
            $producto = Productos::where('id', $id)->where('estado', 1)->first();

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado'
                ], 404);
            }

            return response()->json($producto, 200);
        } catch (Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el producto',
                'error' => config('app.debug') ? $th->getMessage() : null
            ], 500);
        }
    }
}
