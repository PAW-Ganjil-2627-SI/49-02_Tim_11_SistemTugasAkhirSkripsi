<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NomorGedung;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NomorGedungApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $keyword = $request->query('cari');

        $gedungs = NomorGedung::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where('nama_gedung', 'like', "%{$keyword}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar nomor gedung berhasil diambil.',
            'total' => $gedungs->count(),
            'data' => $gedungs,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_gedung' => ['required', 'string', 'max:100'],
        ], [
            'nama_gedung.required' => 'Nomor atau nama gedung wajib diisi.',
        ]);

        $gedung = NomorGedung::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data gedung berhasil ditambahkan.',
            'data' => $gedung,
        ], 201);
    }

    public function show(NomorGedung $gedung): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail gedung berhasil diambil.',
            'data' => $gedung,
        ], 200);
    }

    public function update(Request $request, NomorGedung $gedung): JsonResponse
    {
        $presence = $request->isMethod('patch') ? 'sometimes' : 'required';

        $validated = $request->validate([
            'nama_gedung' => [$presence, 'string', 'max:100'],
        ], [
            'nama_gedung.required' => 'Nomor atau nama gedung wajib diisi.',
        ]);

        $gedung->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data gedung berhasil diperbarui.',
            'data' => $gedung,
        ], 200);
    }

    public function destroy(NomorGedung $gedung): JsonResponse
    {
        $gedung->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data gedung berhasil dihapus.',
            'data' => null,
        ], 200);
    }
}
