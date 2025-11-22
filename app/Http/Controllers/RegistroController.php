<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use App\Http\Requests\StoreRegistroRequest;
use App\Http\Requests\UpdateRegistroRequest;
use App\Http\Resources\RegistroResource;
use Illuminate\Http\JsonResponse;

class RegistroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $registros = Registro::with(['provincia', 'distrito', 'region'])->get();
            
            return response()->json([
                'success' => true,
                'data' => RegistroResource::collection($registros),
                'message' => 'Registros obtenidos exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los registros',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRegistroRequest $request): JsonResponse
    {
        try {
            $registro = Registro::create($request->validated());
            $registro->load(['provincia', 'distrito', 'region']);
            
            return response()->json([
                'success' => true,
                'data' => new RegistroResource($registro),
                'message' => 'Registro creado exitosamente'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el registro',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $registro = Registro::with(['provincia', 'distrito', 'region'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => new RegistroResource($registro),
                'message' => 'Registro obtenido exitosamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
                'errors' => ['id' => 'El registro con el ID especificado no existe.']
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el registro',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRegistroRequest $request, string $id): JsonResponse
    {
        try {
            $registro = Registro::findOrFail($id);
            $registro->update($request->validated());
            $registro->load(['provincia', 'distrito', 'region']);
            
            return response()->json([
                'success' => true,
                'data' => new RegistroResource($registro),
                'message' => 'Registro actualizado exitosamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
                'errors' => ['id' => 'El registro con el ID especificado no existe.']
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el registro',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $registro = Registro::findOrFail($id);
            $registro->delete();
            
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Registro eliminado exitosamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registro no encontrado',
                'errors' => ['id' => 'El registro con el ID especificado no existe.']
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el registro',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }
}
