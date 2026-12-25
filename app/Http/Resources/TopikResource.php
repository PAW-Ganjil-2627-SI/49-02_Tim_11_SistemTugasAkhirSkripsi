<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TopikResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'topik_utama' => $this->topik_utama,
            'keywords' => $this->keywords,
            'deskripsi' => $this->deskripsi,
            'studi_kasus' => $this->studi_kasus,
        ];
    }
}
