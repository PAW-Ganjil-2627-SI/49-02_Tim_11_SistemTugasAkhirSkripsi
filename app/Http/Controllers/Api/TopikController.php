<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TopikResource;
use App\Models\Topik;
use Illuminate\Http\Request;

class TopikController extends Controller
{
    // GET /api/topik?cari=&per_page=
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $topik = Topik::query()
            ->when($filter['cari'] ?? null, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('topik_utama', 'like', "%{$cari}%")
                      ->orWhere('keywords', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nama')
            ->paginate($filter['per_page'] ?? 10)
            ->withQueryString();

        return TopikResource::collection($topik);
    }

    // POST /api/topik
    public function store(Request $request)
    {
        $request->merge(['id' => strtolower(trim((string) $request->input('id')))]);

        $data = $request->validate(
            ['id' => ['required', 'regex:/^[a-z0-9_-]{1,50}$/', 'unique:topik,id']] + $this->rules($request),
            [
                'id.regex' => 'ID hanya boleh huruf kecil, angka, - dan _',
                'id.unique' => 'ID sudah dipakai',
            ]
        );

        $topik = Topik::create(array_map(fn ($v) => $v ?? '', $data));

        return (new TopikResource($topik->refresh()))->response()->setStatusCode(201);
    }

    // GET /api/topik/{id}
    public function show(Topik $topik)
    {
        return new TopikResource($topik);
    }

    // PUT / PATCH /api/topik/{id}
    public function update(Request $request, Topik $topik)
    {
        $data = $request->validate($this->rules($request));

        $topik->update(array_map(fn ($v) => $v ?? '', $data));

        return new TopikResource($topik);
    }

    // DELETE /api/topik/{id}
    public function destroy(Topik $topik)
    {
        $topik->delete();

        return response()->json(['message' => 'Topik berhasil dihapus.']);
    }

    private function rules(Request $request): array
    {
        $sebagian = $request->isMethod('patch') ? ['sometimes'] : [];

        return [
            'nama' => [...$sebagian, 'required', 'string', 'max:255'],
            'topik_utama' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'studi_kasus' => ['nullable', 'string'],
        ];
    }
}
