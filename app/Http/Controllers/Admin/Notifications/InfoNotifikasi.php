<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Notifikasi umum yang disimpan ke database (tabel notifications).
 * Yang disimpan adalah kunci terjemahan + parameter, bukan teks jadi,
 * sehingga tampil sesuai bahasa penerima (ID/EN).
 */
class InfoNotifikasi extends Notification
{
    public function __construct(
        public string $kunci,
        public array $param = [],
        public ?string $url = null,
        public string $jenis = 'info',   // info | sukses | peringatan
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kunci' => $this->kunci,
            'param' => $this->param,
            'url'   => $this->url,
            'jenis' => $this->jenis,
        ];
    }
}
