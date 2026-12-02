<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ingin_penggalang' => 'boolean',
        ];
    }

    // Identitas penggalang dianggap terverifikasi bila pengajuannya disetujui admin.
    // Akun yang tidak mendaftar sebagai penggalang (diangkat admin / akun demo) tidak perlu pengajuan.
    public function penggalangTerverifikasi(): bool
    {
        if (! $this->ingin_penggalang) {
            return true;
        }

        return $this->pengajuanPenggalangDana()->where('status', 'disetujui')->exists();
    }

    // Memilih penggalang saat daftar tapi belum mengirim data identitas sama sekali
    public function perluLengkapiDataPenggalang(): bool
    {
        return ! $this->penggalangTerverifikasi()
            && ! $this->pengajuanPenggalangDana()->exists();
    }

    public function donatur()
    {
        return $this->hasOne(\App\Models\Donatur::class);
    }

    public function pengajuanPenggalangDana(): HasMany
    {
        return $this->hasMany(PengajuanPenggalangDana::class);
    }

    public function pengajuanDiproses(): HasMany
    {
        return $this->hasMany(PengajuanPenggalangDana::class, 'diproses_oleh');
    }
}
