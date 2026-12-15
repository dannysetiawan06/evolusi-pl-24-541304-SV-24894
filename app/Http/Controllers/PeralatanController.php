<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Peralatan::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_alat' => 'required|string|max:50|unique:peralatans,kode_alat',
            'nama_alat' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak_ringan,perlu_kalibrasi',
            'lokasi' => 'required|string|max:150',
        ]);

        $peralatan = Peralatan::create($validated);

        return response()->json([
            'status' => 'created',
            'data' => $peralatan,
        ], 201);
    }

    public function show(Peralatan $peralatan): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $peralatan,
        ]);
    }

    public function update(Request $request, Peralatan $peralatan): JsonResponse
    {
        $validated = $request->validate([
            'kode_alat' => 'sometimes|string|max:50|unique:peralatans,kode_alat,'.$peralatan->id,
            'nama_alat' => 'sometimes|string|max:150',
            'kategori' => 'sometimes|string|max:100',
            'jumlah' => 'sometimes|integer|min:1',
            'kondisi' => 'sometimes|in:baik,rusak_ringan,perlu_kalibrasi',
            'lokasi' => 'sometimes|string|max:150',
        ]);

        $peralatan->update($validated);

        return response()->json([
            'status' => 'updated',
            'data' => $peralatan->fresh(),
        ]);
    }

    public function destroy(Peralatan $peralatan): JsonResponse
    {
        $peralatan->delete();

        return response()->json([
            'status' => 'deleted',
        ]);
    }
}
