<?php

namespace App\Http\Controllers;

use App\Models\Soldier;
use Cloudinary\Cloudinary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SoldierController extends Controller
{
    public function indexSoldier(): JsonResponse
    {
        return response()->json(Soldier::with('services')->get());
    }

    public function storeSoldier(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'edad' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('foto')) {
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => config('services.cloudinary.cloud_name'),
                    'api_key' => config('services.cloudinary.api_key'),
                    'api_secret' => config('services.cloudinary.api_secret'),
                ],
                'url' => [
                    'secure' => true,
                ],
            ]);

            $result = $cloudinary->uploadApi()->upload(
                $request->file('foto')->getRealPath(),
                [
                    'folder' => 'soldiers',
                    'resource_type' => 'image',
                ]
            );

            $validated['foto'] = $result['secure_url'];
        }

        $soldier = Soldier::create($validated);

        return response()->json([
            'message' => 'Soldado creado con éxito.',
            'data' => $soldier->load('services'),
        ], 201);
    }

    public function showSoldier(Soldier $soldier): JsonResponse
    {
        return response()->json($soldier->load('services'));
    }

    public function updateSoldier(Request $request, Soldier $soldier): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'edad' => ['sometimes', 'required', 'string', 'max:255'],
            'foto' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('foto')) {
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => config('services.cloudinary.cloud_name'),
                    'api_key' => config('services.cloudinary.api_key'),
                    'api_secret' => config('services.cloudinary.api_secret'),
                ],
                'url' => ['secure' => true],
            ]);

            $result = $cloudinary->uploadApi()->upload(
                $request->file('foto')->getRealPath(),
                ['folder' => 'soldiers', 'resource_type' => 'image']
            );

            $validated['foto'] = $result['secure_url'];
        }

        $soldier->update($validated);

        return response()->json([
            'message' => 'Soldado actualizado con éxito.',
            'data' => $soldier->load('services'),
        ]);
    }

    public function destroySoldier(Soldier $soldier): JsonResponse
    {
        $soldier->delete();

        return response()->json([
            'message' => 'Soldado eliminado con éxito.',
        ]);
    }
}