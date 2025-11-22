<?php

namespace App\Http\Controllers;

use App\Models\Provincia;
use App\Models\Distrito;
use App\Models\Region;
use Illuminate\Http\JsonResponse;

class UbicacionController extends Controller
{
    /**
     * Get all provincias.
     */
    public function getProvincias(): JsonResponse
    {
        try {
            $provincias = Provincia::all(['id', 'name']);
            
            return response()->json([
                'success' => true,
                'data' => $provincias,
                'message' => 'Provincias obtenidas exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las provincias',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Get distritos by provincia_id.
     */
    public function getDistritos(string $provincia_id): JsonResponse
    {
        try {
            $provincia = Provincia::findOrFail($provincia_id);
            $distritos = Distrito::where('provincia_id', $provincia_id)
                ->get(['id', 'name', 'provincia_id']);
            
            return response()->json([
                'success' => true,
                'data' => $distritos,
                'message' => 'Distritos obtenidos exitosamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Provincia no encontrada',
                'errors' => ['provincia_id' => 'La provincia con el ID especificado no existe.']
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los distritos',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }

    /**
     * Get regiones by distrito_id.
     */
    public function getRegiones(string $distrito_id): JsonResponse
    {
        try {
            $distrito = Distrito::findOrFail($distrito_id);
            $regiones = Region::where('distrito_id', $distrito_id)
                ->get(['id', 'name', 'distrito_id']);
            
            return response()->json([
                'success' => true,
                'data' => $regiones,
                'message' => 'Regiones obtenidas exitosamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Distrito no encontrado',
                'errors' => ['distrito_id' => 'El distrito con el ID especificado no existe.']
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las regiones',
                'errors' => ['error' => $e->getMessage()]
            ], 500);
        }
    }
}
