<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KampanyeResource extends JsonResource
{
    /**
     * Field tambahan di bawah dipakai halaman Kampanye (kartu & tabel) dan form ubah.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $kategori = $this->relationLoaded('kategori') ? $this->kategori : null;

        return array_merge(parent::toArray($request), [
            'kategori'        => $kategori?->nama,                // nama asli (dipakai untuk ikon)
            'kategori_tampil' => $kategori?->nama_tampil,       // nama sesuai bahasa aktif
            'judul_tampil'  => $this->judul_tampil,
            'gambar_url'    => $this->gambar_url,
            'tahun'         => $this->tahun_mulai,
            'target'        => (int) $this->target_dana,
            'terkumpul'     => (int) ($this->terkumpul ?? 0),    // hanya donasi terverifikasi
            'jumlah_donasi' => (int) ($this->jumlah_donasi ?? 0), // hanya donasi terverifikasi
        ]);
    }
}
