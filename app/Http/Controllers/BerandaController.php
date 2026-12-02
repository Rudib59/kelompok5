<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\Kampanye;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __invoke(Request $request)
    {
        $terverifikasi = fn ($q) => $q->whereNotNull('tanggal_verifikasi');

        $kategoris = Kategori::withCount(['kampanyes' => fn ($q) => $q->where('status', 'disetujui')])
            ->orderBy('nama')->get();

        // Kategori terpilih (null = semua). Id yang tidak dikenal diabaikan.
        $kategoriAktif = $kategoris->firstWhere('id', (int) $request->query('kategori'));

        $kampanyes = Kampanye::with('kategori')
            ->where('status', 'disetujui')   // hanya kampanye yang sudah disetujui admin yang tampil ke publik
            ->when($kategoriAktif, fn ($q) => $q->where('kategori_id', $kategoriAktif->id))
            ->withSum(['donasis as terkumpul' => $terverifikasi], 'nominal')
            ->latest()
            ->paginate(9)
            ->withQueryString()
            ->fragment('kampanye');

        return view('beranda', [
            'jumlahKampanye' => Kampanye::where('status', 'disetujui')->count(),
            'jumlahDonatur'  => Donatur::count(),
            'jumlahDonasi'   => Donasi::whereNotNull('tanggal_verifikasi')->count(),
            'totalTerkumpul' => Donasi::whereNotNull('tanggal_verifikasi')->sum('nominal'),
            'kategoris'      => $kategoris,
            'kategoriAktif'  => $kategoriAktif,
            'kampanyes'      => $kampanyes,
        ]);
    }
}
