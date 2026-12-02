<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\InfoNotifikasi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class Notifikasi
{
    /** Kirim ke satu user atau banyak user. Kegagalan notifikasi tidak boleh menggagalkan aksi utama. */
    public static function kirim(User|Collection|null $penerima, string $kunci, array $param = [], ?string $url = null, string $jenis = 'info'): void
    {
        try {
            $penerima = $penerima instanceof Collection ? $penerima : collect([$penerima])->filter();

            if ($penerima->isEmpty()) {
                return;
            }

            Notification::send($penerima, new InfoNotifikasi($kunci, $param, $url, $jenis));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Kirim ke semua user dengan role tertentu (pelaku aksi tidak ikut diberi notifikasi). */
    public static function keRole(string|array $role, string $kunci, array $param = [], ?string $url = null, string $jenis = 'info'): void
    {
        try {
            $penerima = User::role($role)->get()->reject(fn ($u) => $u->id === auth()->id());
        } catch (\Throwable $e) {
            report($e);

            return;
        }

        self::kirim($penerima, $kunci, $param, $url, $jenis);
    }
}
