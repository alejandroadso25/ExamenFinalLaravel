<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuartel;
use Illuminate\Http\JsonResponse;

class CuartelController extends Controller
{
    public function indexCuartel(): JsonResponse
    {
        return response()->json(Cuartel::with('services')->get());
    }

    public function storeCuartel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
        ]);

        $cuartel = Cuartel::create($validated);

        return response()->json([
            'message' => 'Cuartel creado con éxito.',
            'data' => $cuartel->load('services'),
        ], 201);
    }

    public function showCuartel(Cuartel $cuartel): JsonResponse
    {
        return response()->json($cuartel->load('services'));
    }

    public function updateCuartel(Request $request, Cuartel $cuartel): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'direccion' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $cuartel->update($validated);

        return response()->json([
            'message' => 'Cuartel actualizado con éxito.',
            'data' => $cuartel->load('services'),
        ]);
    }

    public function destroyCuartel(Cuartel $cuartel): JsonResponse
    {
        $cuartel->delete();

        return response()->json([
            'message' => 'Cuartel eliminado con éxito.',
        ]);
    }
}
