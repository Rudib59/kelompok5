<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    private function getRekap()
    {
        return Donasi::join('kampanyes', 'kampanyes.id', '=', 'donasis.kampanye_id')
            ->whereNotNull('donasis.tanggal_verifikasi')
            ->selectRaw('kampanyes.id, kampanyes.judul, kampanyes.judul_en, kampanyes.target_dana, COUNT(donasis.id) as jumlah, SUM(donasis.nominal) as total')
            ->groupBy('kampanyes.id', 'kampanyes.judul', 'kampanyes.judul_en', 'kampanyes.target_dana')
            ->orderByDesc('total')
            ->get();
    }

    private function getRincian()
    {
        return Donasi::with(['donatur', 'kampanye'])
            ->whereNotNull('tanggal_verifikasi')
            ->latest('tanggal_verifikasi')
            ->latest('id')
            ->get();
    }

    public function index()
    {
        $rekap = $this->getRekap();
        $rincianPerKampanye = $this->getRincian()->groupBy('kampanye_id');

        return view('laporan.index', compact('rekap', 'rincianPerKampanye'));
    }

    public function exportPdf()
    {
        $rekap = $this->getRekap();
        $rincian = $this->getRincian();
        $pdf = Pdf::loadView('laporan.pdf', compact('rekap', 'rincian'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-penggalangan-dana-' . now()->format('Y-m-d') . '.pdf');
    }
}
