<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    protected $table = 'donasis';
    protected $fillable = ['donatur_id', 'kampanye_id', 'tanggal_donasi', 'tanggal_verifikasi', 'nominal'];

    // Kode unik donasi, dipakai sebagai isi barcode. Contoh: GK-00123
    public function getKodeAttribute(): string
    {
        return 'GK-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function donatur() { return $this->belongsTo(Donatur::class); }
    public function kampanye() { return $this->belongsTo(Kampanye::class); }
}
