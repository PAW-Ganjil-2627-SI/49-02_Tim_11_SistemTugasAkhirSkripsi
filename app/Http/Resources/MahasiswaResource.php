<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nim' => $this->nim,
            'nama' => $this->nama,
            'angkatan' => (int) $this->angkatan,
            'sks_lulus' => (int) $this->sks_lulus,
            'status_keaktifan' => $this->status_keaktifan,
            'gambar_url' => $this->gambar ? Storage::disk('public')->url($this->gambar) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
