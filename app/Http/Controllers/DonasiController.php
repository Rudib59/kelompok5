<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Support\Notifikasi;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DonasiController extends Controller
{
    public function index(Request $request)   // admin dan petugas
    {
        $donasis = Donasi::with(['donatur', 'kampanye'])
            ->when($request->status === 'pending', fn ($q) => $q->where('payment_status', 'pending')->whereNull('tanggal_verifikasi'))
            ->when($request->status === 'paid', fn ($q) => $q->where(fn ($sub) => $sub->where('payment_status', 'paid')->orWhereNotNull('tanggal_verifikasi')))
            ->when($request->status === 'cancelled', fn ($q) => $q->where('payment_status', 'cancelled'))
            ->when($request->metode, fn ($q, $m) => $q->where('payment_method', $m))
            ->when($request->tanggal, fn ($q, $t) => $q->whereDate('tanggal_donasi', $t))
            ->latest()->paginate(15)->withQueryString();

        return view('donasi.index', [
            'donasis'          => $donasis,
            'status'           => $request->status,
            'metode'           => $request->metode,
            'tanggal'          => $request->tanggal,
            'jumlahSemua'      => Donasi::count(),
            'jumlahBerhasil'   => Donasi::where(fn ($q) => $q->where('payment_status', 'paid')->orWhereNotNull('tanggal_verifikasi'))->count(),
            'jumlahPending'    => Donasi::where('payment_status', 'pending')->whereNull('tanggal_verifikasi')->count(),
            'jumlahDibatalkan' => Donasi::where('payment_status', 'cancelled')->count(),
        ]);
    }

    public function riwayat(Request $request)   // hanya milik sendiri
    {
        abort_if($request->user()->hasAnyRole(['super_admin', 'admin', 'petugas']), 403);

        $donasis = Donasi::with('kampanye')
            ->whereHas('donatur', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->paginate(15);

        return view('donasi.riwayat', compact('donasis'));
    }

    public function store(Request $request)   // mengajukan donasi (status awal pending)
    {
        $min = (int) config('galangkita.nominal.donasi_min');
        $maks = (int) config('galangkita.nominal.donasi_maks');

        $data = $request->validate([
            'kampanye_id'    => ['required', 'exists:kampanyes,id'],
            'nominal'        => ['required', 'regex:/^[0-9]+$/', 'integer', 'gt:0', 'between:' . $min . ',' . $maks],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Donasi::METODE_PEMBAYARAN))],
        ], [
            'kampanye_id.exists'      => __('Kampanye tidak ditemukan.'),
            'nominal.required'        => __('validasi.wajib'),
            'nominal.regex'           => __('validasi.nominal_angka'),
            'nominal.integer'         => __('validasi.nominal_angka'),
            'nominal.gt'              => __('validasi.nominal_positif'),
            'nominal.between'         => __('validasi.nominal_rentang', ['min' => Rupiah::format($min), 'max' => Rupiah::format($maks)]),
            'payment_method.required' => __('Pilih metode pembayaran terlebih dahulu.'),
            'payment_method.in'       => __('Metode pembayaran tidak valid.'),
        ]);

        $user = $request->user();
        $donatur = $user->donatur ?? \App\Models\Donatur::firstOrCreate(
            ['user_id' => $user->id],
            ['nama' => $user->name, 'email' => $user->email, 'no_telepon' => '-']
        );

        $orderId = 'GK-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(6));
        $prefix = Donasi::METODE_PEMBAYARAN[$data['payment_method']]['prefix'] ?? '99';
        $reference = $prefix . str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);

        $donasi = Donasi::create($data + [
            'donatur_id'         => $donatur->id,
            'tanggal_donasi'     => now()->toDateString(),
            'tanggal_verifikasi' => null,
            'order_id'           => $orderId,
            'payment_status'     => 'pending',
            'payment_reference'  => $reference,
        ]);

        $donasi->load('kampanye');

        Notifikasi::kirim(
            $request->user(),
            'Transaksi donasi :order (:nominal) berhasil dibuat. Silakan selesaikan pembayaran simulasi.',
            ['order' => $donasi->order_id, 'nominal' => Rupiah::format($donasi->nominal)],
            route('donasi.show', $donasi->id, false),
            'info'
        );

        return redirect()
            ->route('donasi.show', $donasi->id)
            ->with('info', __('Transaksi dibuat. Silakan ikuti instruksi pembayaran simulasi.'));
    }

    public function simulasikan(Request $request, Donasi $donasi)
    {
        Gate::authorize('view', $donasi);
        abort_if($donasi->donatur?->user_id !== $request->user()->id, 403);

        $hasil = DB::transaction(function () use ($donasi) {
            $locked = Donasi::with(['donatur.user', 'kampanye.user'])
                ->whereKey($donasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Idempotent: jika sudah paid, jangan proses ulang
            if ($locked->payment_status === 'paid' && $locked->tanggal_verifikasi !== null) {
                return 'already_paid';
            }

            if ($locked->payment_status === 'cancelled') {
                return 'cancelled';
            }

            $locked->update([
                'payment_status'     => 'paid',
                'paid_at'            => now(),
                'tanggal_verifikasi' => now()->toDateString(),
            ]);

            $param = [
                'nominal' => Rupiah::format($locked->nominal),
                'nama'    => $locked->donatur?->nama ?? 'Donatur',
                'judul'   => $locked->kampanye?->judul ?? 'Kampanye',
            ];

            Notifikasi::kirim(
                $locked->donatur?->user,
                "Pembayaran donasi :nominal untuk ':judul' berhasil!",
                $param,
                route('donasi.show', $locked->id, false),
                'sukses'
            );

            Notifikasi::keRole(
                ['super_admin', 'admin', 'petugas'],
                'Donasi baru :nominal dari :nama telah dibayar.',
                $param,
                route('donasi.show', $locked->id, false),
                'info'
            );

            if ($locked->kampanye?->user) {
                Notifikasi::kirim(
                    $locked->kampanye->user,
                    "Donasi :nominal masuk ke kampanyemu ':judul'.",
                    $param,
                    route('penggalang.kampanye.index', [], false),
                    'sukses'
                );
            }

            return 'paid';
        });

        if ($hasil === 'cancelled') {
            return back()->with('error', __('Transaksi yang sudah dibatalkan tidak dapat dibayar.'));
        }

        if ($hasil === 'already_paid') {
            return back()->with('info', __('Transaksi ini sudah dibayar sebelumnya.'));
        }

        return back()->with('success', __('Pembayaran simulasi berhasil! Terima kasih atas donasi Anda.'));
    }

    public function batalkan(Request $request, Donasi $donasi)
    {
        Gate::authorize('view', $donasi);
        abort_if($donasi->donatur?->user_id !== $request->user()->id, 403);

        $hasil = DB::transaction(function () use ($donasi) {
            $locked = Donasi::with('donatur.user')
                ->whereKey($donasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->payment_status !== 'pending' || $locked->tanggal_verifikasi !== null) {
                return false;
            }

            $locked->update(['payment_status' => 'cancelled']);

            Notifikasi::kirim(
                $locked->donatur?->user,
                'Transaksi donasi :order dibatalkan.',
                ['order' => $locked->order_id ?? $locked->kode],
                route('donasi.show', $locked->id, false),
                'info'
            );

            return true;
        });

        if (! $hasil) {
            return back()->with('error', __('Transaksi ini tidak dapat dibatalkan.'));
        }

        return back()->with('success', __('Transaksi donasi telah dibatalkan.'));
    }

    public function verifikasi(Donasi $donasi)
    {
        $donasi->update([
            'payment_status'     => 'paid',
            'paid_at'            => $donasi->paid_at ?? now(),
            'tanggal_verifikasi' => now()->toDateString(),
        ]);
        $donasi->load('donatur.user', 'kampanye.user');

        $param = ['nominal' => Rupiah::format($donasi->nominal), 'judul' => $donasi->kampanye->judul];

        Notifikasi::kirim($donasi->donatur?->user, "Donasimu :nominal untuk ':judul' telah diverifikasi.", $param,
            route('donasi.show', $donasi->id, false), 'sukses');
        Notifikasi::kirim($donasi->kampanye->user, "Donasi :nominal masuk ke kampanyemu ':judul'.", $param,
            route('penggalang.kampanye.index', [], false), 'sukses');

        return back()->with('success', __('Donasi diverifikasi.'));
    }

    public function show($id)
    {
        $donasi = Donasi::with(['donatur', 'kampanye'])->findOrFail($id);

        Gate::authorize('view', $donasi);

        return view('donasi.show', compact('donasi'));
    }
}
