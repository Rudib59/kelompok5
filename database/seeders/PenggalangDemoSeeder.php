<?php

namespace Database\Seeders;

use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\Kampanye;
use App\Models\Kategori;
use App\Models\PengajuanPenggalangDana;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data demo untuk akun penggalang dana (penggalang@gmail.com): identitas sudah
 * diverifikasi, punya satu kampanye aktif dengan donasi, dan satu kampanye yang
 * masih menunggu persetujuan. Aman dijalankan berulang.
 */
class PenggalangDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'penggalang@gmail.com')->first();
        $kategori = Kategori::pluck('id', 'nama');

        if (! $user || $kategori->isEmpty()) {
            return;
        }

        $adminId = User::where('email', env('SEED_ADMIN_EMAIL', 'admin@gmail.com'))->value('id');

        PengajuanPenggalangDana::updateOrCreate(['user_id' => $user->id], [
            'nama_lengkap'  => 'Penggalang Demo',
            'nik'           => '3578010101010001',
            'foto_ktp'      => 'demo/ktp-demo.png',
            'no_whatsapp'   => '081234567891',
            'alamat'        => 'Jl. Contoh No. 1, Surabaya, Jawa Timur',
            'alasan'        => 'Akun demo untuk menunjukkan alur penggalang dana pada presentasi aplikasi.',
            'status'        => 'disetujui',
            'catatan_admin' => null,
            'diproses_oleh' => $adminId,
            'diproses_pada' => now(),
        ]);

        $aktif = Kampanye::updateOrCreate(['judul' => 'Buku dan Perpustakaan untuk Anak Pelosok'], [
            'user_id'       => $user->id,
            'kategori_id'   => $kategori['Pendidikan'] ?? $kategori->first(),
            'judul_en'      => 'Books and a Library for Remote Village Children',
            'penggalang'    => $user->name,
            'lokasi'        => 'Sumenep, Jawa Timur',
            'deskripsi'     => 'Kampanye demo: pengadaan buku bacaan dan sudut baca untuk sekolah dasar di daerah terpencil.',
            'deskripsi_en'  => 'Demo campaign: reading books and a reading corner for primary schools in remote areas.',
            'tahun_mulai'   => 2026,
            'target_dana'   => 5000000,
            'status'        => 'disetujui',
            'diproses_oleh' => $adminId,
            'diproses_pada' => now(),
        ]);

        Kampanye::updateOrCreate(['judul' => 'Operasi Katarak Gratis untuk Lansia'], [
            'user_id'       => $user->id,
            'kategori_id'   => $kategori['Kesehatan'] ?? $kategori->first(),
            'judul_en'      => 'Free Cataract Surgery for the Elderly',
            'penggalang'    => $user->name,
            'lokasi'        => 'Surabaya, Jawa Timur',
            'deskripsi'     => 'Kampanye demo: biaya operasi katarak bagi lansia prasejahtera. Masih menunggu persetujuan admin.',
            'deskripsi_en'  => 'Demo campaign: cataract surgery costs for low-income seniors. Still awaiting admin approval.',
            'tahun_mulai'   => 2026,
            'target_dana'   => 8000000,
            'status'        => 'menunggu',
        ]);

        // Donasi terverifikasi supaya progress di dashboard penggalang terisi
        $donaturs = Donatur::whereIn('email', ['donatur1@gmail.com', 'donatur2@gmail.com'])->get();

        foreach ($donaturs as $i => $donatur) {
            foreach ([90000, 150000] as $nominal) {
                $tanggal = now()->subDays($i + 1)->toDateString();

                Donasi::firstOrCreate(
                    ['donatur_id' => $donatur->id, 'kampanye_id' => $aktif->id, 'nominal' => $nominal],
                    ['tanggal_donasi' => $tanggal, 'tanggal_verifikasi' => $tanggal]
                );
            }
        }
    }
}
