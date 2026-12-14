<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function indexService(): JsonResponse
    {
        return response()->json(Service::with(['soldier', 'cuartel'])->get());
    }

    public function storeService(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'soldier_id' => ['required', 'integer', 'exists:soldiers,id'],
            'cuartel_id' => ['required', 'integer', 'exists:cuartels,id'],
        ]);

        $service = Service::create($validated);

        return response()->json([
            'message' => 'Servicio creado con éxito.',
            'data' => $service->load(['soldier', 'cuartel']),
        ], 201);
    }

    public function showService(Service $service): JsonResponse
    {
        return response()->json($service->load(['soldier', 'cuartel']));
    }

    public function updateService(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'fecha' => ['sometimes', 'required', 'date'],
            'soldier_id' => ['sometimes', 'required', 'integer', 'exists:soldiers,id'],
            'cuartel_id' => ['sometimes', 'required', 'integer', 'exists:cuartels,id'],
        ]);

        $service->update($validated);

        return response()->json([
            'message' => 'Servicio actualizado con éxito.',
            'data' => $service->load(['soldier', 'cuartel']),
        ]);
    }

    public function destroyService(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json([
            'message' => 'Servicio eliminado con éxito.',
        ]);
    }
}
