<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FasilitasRuang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasRuangApiController extends Controller
{
    private const STATUS = ['Ada', 'Tidak Ada'];

    public function index(Request $request): JsonResponse
    {
        $keyword = $request->query('cari');
        $proyektor = $request->query('proyektor');
        $pc = $request->query('pc');

        $fasilitas = FasilitasRuang::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where('nama_ruang', 'like', "%{$keyword}%");
            })
            ->when($proyektor, function ($query, $proyektor) {
                $query->where('proyektor', $proyektor);
            })
            ->when($pc, function ($query, $pc) {
                $query->where('pc', $pc);
            })
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar fasilitas ruang berhasil diambil.',
            'total' => $fasilitas->count(),
            'data' => $fasilitas,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_ruang' => ['required', 'string', 'max:100'],
            'proyektor' => ['required', Rule::in(self::STATUS)],
            'pc' => ['required', Rule::in(self::STATUS)],
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'proyektor.required' => 'Status proyektor wajib dipilih.',
            'proyektor.in' => 'Status proyektor tidak valid.',
            'pc.required' => 'Status PC wajib dipilih.',
            'pc.in' => 'Status PC tidak valid.',
        ]);

        $fasilitas = FasilitasRuang::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas berhasil ditambahkan.',
            'data' => $fasilitas,
        ], 201);
    }

    public function show(FasilitasRuang $fasilitas): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail fasilitas ruang berhasil diambil.',
            'data' => $fasilitas,
        ], 200);
    }

    public function update(Request $request, FasilitasRuang $fasilitas): JsonResponse
    {
        $presence = $request->isMethod('patch') ? 'sometimes' : 'required';

        $validated = $request->validate([
            'nama_ruang' => [$presence, 'string', 'max:100'],
            'proyektor' => [$presence, Rule::in(self::STATUS)],
            'pc' => [$presence, Rule::in(self::STATUS)],
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'proyektor.required' => 'Status proyektor wajib dipilih.',
            'proyektor.in' => 'Status proyektor tidak valid.',
            'pc.required' => 'Status PC wajib dipilih.',
            'pc.in' => 'Status PC tidak valid.',
        ]);

        $fasilitas->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas berhasil diperbarui.',
            'data' => $fasilitas,
        ], 200);
    }

    public function destroy(FasilitasRuang $fasilitas): JsonResponse
    {
        $fasilitas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data fasilitas berhasil dihapus.',
            'data' => null,
        ], 200);
    }
}
