<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterRuang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterRuangApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $keyword = $request->query('cari');
        $gedung = $request->query('gedung');

        $ruangs = MasterRuang::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_ruang', 'like', "%{$keyword}%")
                        ->orWhere('gedung', 'like', "%{$keyword}%");
                });
            })
            ->when($gedung, function ($query, $gedung) {
                $query->where('gedung', 'like', "%{$gedung}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar master ruang sidang berhasil diambil.',
            'total' => $ruangs->count(),
            'data' => $ruangs,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_ruang' => ['required', 'string', 'max:100'],
            'gedung' => ['required', 'string', 'max:100'],
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'gedung.required' => 'Gedung wajib diisi.',
        ]);

        $ruang = MasterRuang::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data ruang berhasil ditambahkan.',
            'data' => $ruang,
        ], 201);
    }

    public function show(MasterRuang $ruang): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail ruang sidang berhasil diambil.',
            'data' => $ruang,
        ], 200);
    }

    public function update(Request $request, MasterRuang $ruang): JsonResponse
    {
        $presence = $request->isMethod('patch') ? 'sometimes' : 'required';

        $validated = $request->validate([
            'nama_ruang' => [$presence, 'string', 'max:100'],
            'gedung' => [$presence, 'string', 'max:100'],
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'gedung.required' => 'Gedung wajib diisi.',
        ]);

        $ruang->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data ruang berhasil diperbarui.',
            'data' => $ruang,
        ], 200);
    }

    public function destroy(MasterRuang $ruang): JsonResponse
    {
        $ruang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data ruang berhasil dihapus.',
            'data' => null,
        ], 200);
    }
}
