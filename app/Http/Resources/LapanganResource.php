<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LapanganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_lapangan' => $this->nama_lapangan,
            'harga_per_jam' => $this->harga_per_jam,
            'harga_rupiah' => 'Rp ' . number_format($this->harga_per_jam, 0, ',', '.'),
            'foto_lapangan' => $this->foto_lapangan
                ? asset('storage/' . $this->foto_lapangan)
                : null,
        ];
    }
}