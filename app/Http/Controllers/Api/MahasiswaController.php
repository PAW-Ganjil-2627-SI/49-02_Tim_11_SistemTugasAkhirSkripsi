<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // GET /api/mahasiswa?cari=&angkatan=&status=&per_page=
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['Aktif', 'Tidak Aktif'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $mahasiswa = Mahasiswa::query()
            ->when($filter['cari'] ?? null, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('nim', 'like', "%{$cari}%");
                });
            })
            ->when($filter['angkatan'] ?? null, fn ($q, $v) => $q->where('angkatan', $v))
            ->when($filter['status'] ?? null, fn ($q, $v) => $q->where('status_keaktifan', $v))
            ->latest()
            ->paginate($filter['per_page'] ?? 10)
            ->withQueryString();

        return MahasiswaResource::collection($mahasiswa);
    }

    // POST /api/mahasiswa
    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('foto-mahasiswa', 'public');
        }

        return new MahasiswaResource(Mahasiswa::create($data)); // status 201
    }

    // GET /api/mahasiswa/{id}
    public function show(Mahasiswa $mahasiswa)
    {
        return new MahasiswaResource($mahasiswa);
    }

    // PUT / PATCH /api/mahasiswa/{id}
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate($this->rules($request, $mahasiswa));
        $fotoLama = $mahasiswa->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('foto-mahasiswa', 'public');
        }

        $mahasiswa->update($data);

        if (isset($data['gambar']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return new MahasiswaResource($mahasiswa);
    }

    // DELETE /api/mahasiswa/{id}
    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->gambar) {
            Storage::disk('public')->delete($mahasiswa->gambar);
        }

        $mahasiswa->delete();

        return response()->json(['message' => 'Data mahasiswa berhasil dihapus.']);
    }

    private function rules(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        // PATCH boleh mengirim sebagian field saja
        $wajib = $request->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return [
            'nim' => [...$wajib, 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa?->id)],
            'nama' => [...$wajib, 'string', 'max:255'],
            'angkatan' => [...$wajib, 'integer', 'min:2000', 'max:2100'],
            'sks_lulus' => [...$wajib, 'integer', 'min:0', 'max:255'],
            'status_keaktifan' => [...$wajib, Rule::in(['Aktif', 'Tidak Aktif'])],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
