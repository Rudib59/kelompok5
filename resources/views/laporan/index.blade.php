@extends('layouts.galangkita')
@section('title', 'Laporan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold">{{ __('Laporan Penggalangan Dana') }}</h1>
        <p class="mt-1 text-slate-600">{{ __('Dihitung dari donasi yang sudah terverifikasi.') }}</p>
    </div>
    <a href="{{ route('laporan.export-pdf') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800">
        {{ __('Cetak PDF') }}
    </a>
</div>

@php $maks = max(1, (int) $rekap->max('total')); @endphp
<div class="mt-6 grid gap-4 sm:grid-cols-2">
    <x-stat label="Total dana terverifikasi" :nilai="'Rp ' . number_format($rekap->sum('total'), 0, ',', '.')" ikon="wallet" />
    <x-stat label="Jumlah donasi terverifikasi" :nilai="$rekap->sum('jumlah')" ikon="receipt" warna="bg-sky-50 text-sky-700" />
</div>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-extrabold">{{ __('Dana per kampanye') }}</h2>
    <ul class="mt-4 space-y-4">
        @forelse ($rekap as $r)
            @php $donaturList = $rincianPerKampanye[$r->id] ?? collect(); @endphp
            <li x-data="{ buka: false }" class="rounded-xl border border-slate-100 p-3 transition hover:border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold text-slate-900">{{ app()->getLocale() === 'en' && $r->judul_en ? $r->judul_en : $r->judul }}</span>
                        @if ($r->total > $r->target_dana)
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                                {{ __('Target Tercapai') }} (+Rp {{ number_format($r->total - $r->target_dana, 0, ',', '.') }})
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-slate-500">{{ $r->jumlah }} donasi &middot; <span class="font-extrabold text-slate-900">Rp {{ number_format($r->total, 0, ',', '.') }}</span></span>
                        <button type="button" @click="buka = !buka"
                                class="rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-700 transition hover:bg-teal-100">
                            <span x-text="buka ? '{{ __('Tutup') }}' : '{{ __('Detail') }}'"></span>
                        </button>
                    </div>
                </div>
                <div class="mt-2 h-2.5 rounded-full bg-slate-100"><div class="h-2.5 rounded-full bg-gradient-to-r from-teal-500 to-emerald-400" style="width: {{ $r->total / $maks * 100 }}%"></div></div>

                <div x-show="buka" x-cloak x-transition class="mt-3 overflow-x-auto rounded-xl border border-slate-100 bg-slate-50/70 p-3">
                    <table class="w-full min-w-[480px] text-left text-xs">
                        <thead class="text-[11px] uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="pb-2">{{ __('Tanggal') }}</th>
                                <th class="pb-2">{{ __('Akun / Donatur') }}</th>
                                <th class="pb-2">{{ __('Metode') }}</th>
                                <th class="pb-2 text-right">{{ __('Nominal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70">
                            @foreach ($donaturList as $d)
                                <tr>
                                    <td class="py-2 text-slate-500">{{ $d->tanggal_verifikasi ?? $d->tanggal_donasi }}</td>
                                    <td class="py-2 font-semibold text-slate-800">{{ $d->donatur?->nama ?? '-' }}</td>
                                    <td class="py-2 text-slate-600">{{ $d->metode_nama }}</td>
                                    <td class="py-2 text-right font-bold text-teal-700">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </li>
        @empty
            <li class="py-8 text-center text-slate-500">{{ __('Belum ada donasi terverifikasi.') }}</li>
        @endforelse
    </ul>
</section>
@endsection
