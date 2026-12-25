<?php

// File ini taruh di: app/Http/Controllers/Api/DosenController.php
// (bikin folder "Api" dulu di dalam app/Http/Controllers/ kalau belum ada)
//
// Catatan: ini CONTROLLER BARU khusus API, terpisah dari
// app/Http/Controllers/DosenController.php yang lama.
// Yang lama tetap dipakai buat halaman web (return view),
// yang ini khusus buat balikin data JSON (REST API).
//
// Primary key tabel dosen_bimbingan itu "nidn" (string, bukan angka
// auto-increment), jadi di sini dicari manual pakai where(), bukan
// route-model-binding otomatis.

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    // GET /api/dosen
    // Method GET = "Read", ambil semua data dosen.
    // Kalau berhasil, kembalikan status code 200 OK.
    public function index(Request $request)
    {
        // fitur cari tetep dipertahankan, sama kayak di DosenController lama
        $cari = $request->query('cari', '');

        $daftarDosen = Dosen::where('nama', 'like', "%{$cari}%")
            ->orWhere('nidn', 'like', "%{$cari}%")
            ->orWhere('kepakaran', 'like', "%{$cari}%")
            ->orderBy('nama')
            ->get();

        return response()->json([
            'message' => 'Berhasil mengambil daftar dosen',
            'data' => $daftarDosen,
        ], 200);
    }

    // GET /api/dosen/{nidn}
    // Method GET = "Read" satu data dosen spesifik, dicari berdasarkan nidn
    public function show($nidn)
    {
        $dosen = Dosen::where('nidn', $nidn)->first();

        // kalau datanya tidak ketemu, kembalikan status code 404 Not Found
        if (!$dosen) {
            return response()->json([
                'message' => 'Dosen tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data dosen',
            'data' => $dosen,
        ], 200);
    }

    // POST /api/dosen
    // Method POST = "Create", bikin data dosen baru.
    // Kalau berhasil dibuat, kembalikan status code 201 Created.
    public function store(Request $request)
    {
        $data = $request->validate([
            'nidn' => ['required', 'max:50', 'unique:dosen_bimbingan,nidn'],
            'nama' => 'required|max:255',
            'foto' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'kepakaran' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'pendidikan' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ], [
            'nidn.unique' => 'NIDN sudah terdaftar',
        ]);

        $dosenBaru = Dosen::create($data);

        return response()->json([
            'message' => 'Dosen baru berhasil ditambahkan',
            'data' => $dosenBaru,
        ], 201);
    }

    // PUT /api/dosen/{nidn}
    // Method PUT = "Update", ganti data dosen yang sudah ada
    public function update(Request $request, $nidn)
    {
        $dosen = Dosen::where('nidn', $nidn)->first();

        if (!$dosen) {
            return response()->json([
                'message' => 'Dosen tidak ditemukan',
            ], 404);
        }

        // nidn tidak ikut divalidasi/diupdate di sini, sama kayak di
        // DosenController lama (nidn dianggap tetap/tidak berubah)
        $data = $request->validate([
            'nama' => 'required|max:255',
            'foto' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'kepakaran' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'pendidikan' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $dosen->update($data);

        return response()->json([
            'message' => 'Data dosen berhasil diupdate',
            'data' => $dosen,
        ], 200);
    }

    // DELETE /api/dosen/{nidn}
    // Method DELETE = "Delete", hapus data dosen
    public function destroy($nidn)
    {
        $dosen = Dosen::where('nidn', $nidn)->first();

        if (!$dosen) {
            return response()->json([
                'message' => 'Dosen tidak ditemukan',
            ], 404);
        }

        $dosen->delete();

        return response()->json([
            'message' => 'Dosen berhasil dihapus',
        ], 200);
    }
}