<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\JsonResponse;

class CategoriasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listarCategorias()
    {
        try {
            $datos = Categorias::where('estado', 1)->get();
            if ($datos->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'aun no hay registro de categorias',
                ], 200);
            }
            return response()->json($datos, 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Error al obtener la lista de categorias',
                'error' => $th->getMessage()
            ], 500);
        }
    }


    //Mostrar una sola categoria
    public function mostrarCategoria($id)
    {
        try {
            $datos = Categorias::where('estado', 1)->where('id', $id)->get();
            if ($datos->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'no se encontró esta categorias',
                ], 200);
            }
            return response()->json($datos, 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Error al obtener la lista de categorias',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function crearCategoria(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validacion = $request->validate([
                'nombre' => 'required|string',
                'codigo' => 'nullable|string',
                'otros' => 'nullable|string',
            ]);
            $categorias = Categorias::create($validacion);
            DB::commit();
            return response()->json($categorias, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Error al crear una nueva categoria',
                'error' => $th->getMessage()
            ], 500);
        }
    }


    public function actualizarCategoria(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $validaciones = $request->validate([
                'nombre' => 'sometime|string',
                'codigo' => 'sometime|string',
                'otros' => 'sometime|string'
            ]);

            $categoria = Categorias::where('estado', 1)->where('id', $id)->first();
            if (!$categoria) {
                return response()->json([
                    'success' => false,
                    'message' => 'Categoría no encontrada o inactiva',
                ], 404);
            }

            $categoria->update($validaciones);
            DB::commit();
            return response()->json($categoria, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al atualizar la categoria',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function borrarCategoria($id)
    {
        try {
            DB::beginTransaction();
            $categoria = Categorias::where('estado', 1)->where('id', $id)->first();
            if ($categoria->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la categoria'
                ], 200);
            }
            $categoria->update(['estado', 1]);
            DB::commit();
            return response()->json($categoria);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la categoria',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
