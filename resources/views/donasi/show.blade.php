@extends('layouts.galangkita')
@section('title', 'Detail Donasi')

@section('content')
<div class="mx-auto max-w-xl">
    <a href="javascript:history.back()" class="text-sm font-semibold text-slate-500 hover:text-teal-700">&larr; {{ __('Kembali') }}</a>
    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-teal-700 p-6 text-white">
            <p class="text-sm font-semibold text-teal-100">{{ __('Bukti donasi') }}</p>
            <p class="mt-1 text-3xl font-extrabold">{{ \App\Support\Rupiah::format($donasi->nominal) }}</p>
            <p class="mt-1 text-sm text-teal-100">{{ __('Donasi') }} #{{ str_pad($donasi->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="border-b border-slate-100 p-6 text-center">
            <p class="text-sm font-semibold text-slate-500">{{ __('Barcode pembayaran') }}</p>
            <div id="qr-donasi" class="mx-auto mt-3 grid h-[220px] w-[220px] place-items-center rounded-xl border border-slate-200 bg-white p-2"></div>
            <p class="mt-3 font-mono text-sm font-bold tracking-wider">{{ $donasi->kode }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ __('Simulasi pembayaran (data dummy), tidak ada uang yang berpindah.') }}</p>
        </div>
        <dl class="divide-y divide-slate-100 px-6">
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Donatur') }}</dt><dd class="text-right font-semibold">{{ $donasi->donatur->nama }}<br><span class="text-xs font-normal text-slate-500">{{ $donasi->donatur->email }}</span></dd></div>
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Kampanye') }}</dt><dd class="text-right font-semibold">{{ $donasi->kampanye->judul_tampil }}</dd></div>
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Tanggal donasi') }}</dt><dd class="font-semibold">{{ $donasi->tanggal_donasi }}</dd></div>
            <div class="flex items-center justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Status') }}</dt><dd><x-status-badge :terverifikasi="(bool) $donasi->tanggal_verifikasi" /></dd></div>
            @if ($donasi->tanggal_verifikasi)
                <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Diverifikasi') }}</dt><dd class="font-semibold">{{ $donasi->tanggal_verifikasi }}</dd></div>
            @endif
        </dl>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('qr-donasi');
        if (!el || typeof QRCode === 'undefined') return;
        el.innerHTML = '';
        new QRCode(el, {
            text: @json('GALANGKITA|' . $donasi->kode . '|' . $donasi->nominal),
            width: 200, height: 200,
            correctLevel: QRCode.CorrectLevel.M,
        });
    });
</script>
@endpush
