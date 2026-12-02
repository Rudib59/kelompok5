<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Support\Notifikasi;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DonasiController extends Controller
{
    public function index(Request $request)   // admin dan petugas
    {
        $donasis = Donasi::with(['donatur', 'kampanye'])
            ->when($request->status === 'menunggu', fn ($q) => $q->whereNull('tanggal_verifikasi'))
            ->when($request->status === 'terverifikasi', fn ($q) => $q->whereNotNull('tanggal_verifikasi'))
            ->latest()->paginate(15)->withQueryString();

        return view('donasi.index', [
            'donasis'    => $donasis,
            'status'     => $request->status,
            'jumlahSemua' => Donasi::count(),
            'jumlahMenunggu' => Donasi::whereNull('tanggal_verifikasi')->count(),
        ]);
    }

    public function riwayat(Request $request)   // hanya milik sendiri
    {
        $donasis = Donasi::with('kampanye')
            ->whereHas('donatur', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->paginate(15);

        return view('donasi.riwayat', compact('donasis'));
    }

    public function store(Request $request)   // mengajukan donasi
    {
        $min = (int) config('galangkita.nominal.donasi_min');
        $maks = (int) config('galangkita.nominal.donasi_maks');

        $data = $request->validate([
            'kampanye_id' => ['required', 'exists:kampanyes,id'],
            'nominal'     => ['required', 'regex:/^[0-9]+$/', 'integer', 'gt:0', 'between:' . $min . ',' . $maks],
        ], [
            'kampanye_id.exists' => __('Kampanye tidak ditemukan.'),
            'nominal.required'   => __('validasi.wajib'),
            'nominal.regex'      => __('validasi.nominal_angka'),
            'nominal.integer'    => __('validasi.nominal_angka'),
            'nominal.gt'         => __('validasi.nominal_positif'),
            'nominal.between'    => __('validasi.nominal_rentang', ['min' => Rupiah::format($min), 'max' => Rupiah::format($maks)]),
        ]);

        $donatur = $request->user()->donatur;   // identitas dari sesi, bukan dari input
        abort_if(! $donatur, 403, __('Akun ini belum terhubung ke data donatur.'));

        // Simulasi pembayaran (dummy): barcode langsung ditampilkan dan donasi
        // otomatis terverifikasi, sehingga nominal langsung masuk ke sistem admin.
        $donasi = Donasi::create($data + [
            'donatur_id'         => $donatur->id,
            'tanggal_donasi'     => now()->toDateString(),
            'tanggal_verifikasi' => now()->toDateString(),
        ]);

        $donasi->load('kampanye.user');
        $param = ['nominal' => Rupiah::format($donasi->nominal), 'nama' => $donatur->nama, 'judul' => $donasi->kampanye->judul];

        Notifikasi::keRole(['super_admin', 'admin', 'petugas'], 'Donasi baru :nominal dari :nama.', $param,
            route('donasi.show', $donasi->id, false), 'info');

        if ($donasi->tanggal_verifikasi) {
            Notifikasi::kirim($donasi->kampanye->user, "Donasi :nominal masuk ke kampanyemu ':judul'.", $param,
                route('penggalang.kampanye.index', [], false), 'sukses');
        }

        return redirect()
            ->route('donasi.show', $donasi->id)
            ->with('success', __('Donasi berhasil! Nominal langsung tercatat di sistem.'));
    }

    public function verifikasi(Donasi $donasi)
    {
        $donasi->update(['tanggal_verifikasi' => now()->toDateString()]);
        $donasi->load('donatur.user', 'kampanye.user');

        $param = ['nominal' => Rupiah::format($donasi->nominal), 'judul' => $donasi->kampanye->judul];

        Notifikasi::kirim($donasi->donatur?->user, "Donasimu :nominal untuk ':judul' telah diverifikasi.", $param,
            route('donasi.show', $donasi->id, false), 'sukses');
        Notifikasi::kirim($donasi->kampanye->user, "Donasi :nominal masuk ke kampanyemu ':judul'.", $param,
            route('penggalang.kampanye.index', [], false), 'sukses');

        return back()->with('success', __('Donasi diverifikasi.'));
    }

    // Modul 6 (A4 sudah ditutup): Policy
    public function show($id)
    {
        $donasi = Donasi::with(['donatur', 'kampanye'])->findOrFail($id);

        Gate::authorize('view', $donasi);

        return view('donasi.show', compact('donasi'));
    }
}
