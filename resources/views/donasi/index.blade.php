@extends('layouts.galangkita')
@section('title', 'Daftar Donasi')

@section('content')
<h1 class="text-3xl font-extrabold">{{ __('Daftar Donasi') }}</h1>

<div class="mt-4 flex flex-wrap gap-2">
    @php
        $tabs = [
            [null, __('Semua'), $jumlahSemua],
            ['paid', __('Berhasil'), $jumlahBerhasil],
            ['pending', __('Menunggu'), $jumlahPending],
            ['cancelled', __('Dibatalkan'), $jumlahDibatalkan],
        ];
    @endphp
    @foreach ($tabs as [$val, $label, $jml])
        <a href="{{ route('donasi.index', array_filter(['status' => $val, 'metode' => $metode, 'tanggal' => $tanggal])) }}"
           class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $status === $val ? 'bg-teal-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            {{ $label }} <span class="opacity-70">{{ $jml }}</span>
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('donasi.index') }}" class="mt-4 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    @if ($status)
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    <div>
        <label class="block text-xs font-semibold text-slate-500">{{ __('Metode Pembayaran') }}</label>
        <select name="metode" class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">{{ __('Semua metode') }}</option>
            @foreach (\App\Models\Donasi::METODE_PEMBAYARAN as $key => $info)
                <option value="{{ $key }}" @selected($metode === $key)>{{ $info['nama'] }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-500">{{ __('Tanggal Transaksi') }}</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
    </div>
    <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">{{ __('Filter') }}</button>
    @if ($status || $metode || $tanggal)
        <a href="{{ route('donasi.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">{{ __('Reset') }}</a>
    @endif
</form>

<div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[840px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="p-3">{{ __('No. Transaksi') }}</th>
                <th class="p-3">{{ __('Donatur') }}</th>
                <th class="p-3">{{ __('Kampanye') }}</th>
                <th class="p-3">{{ __('Metode') }}</th>
                <th class="p-3">{{ __('Nominal') }}</th>
                <th class="p-3">{{ __('Tanggal') }}</th>
                <th class="p-3">{{ __('Status') }}</th>
                <th class="p-3 text-right">{{ __('Aksi') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($donasis as $d)
            @php
                $st = $d->status_efektif;
                $stLabel = match ($st) {
                    'paid' => __('Berhasil'),
                    'cancelled' => __('Dibatalkan'),
                    default => __('Menunggu'),
                };
                $stClass = match ($st) {
                    'paid' => 'bg-emerald-100 text-emerald-800',
                    'cancelled' => 'bg-rose-100 text-rose-800',
                    default => 'bg-amber-100 text-amber-800',
                };
            @endphp
            <tr class="hover:bg-slate-50">
                <td class="p-3 font-mono text-xs font-semibold text-slate-700">{{ $d->order_id ?? $d->kode }}</td>
                <td class="p-3 font-semibold">{{ $d->donatur->nama }}</td>
                <td class="max-w-[14rem] truncate p-3 text-slate-600">{{ $d->kampanye->judul_tampil }}</td>
                <td class="p-3 text-xs font-semibold text-slate-700">
                    <div class="flex items-center gap-2">
                        <x-payment-logo :method="$d->payment_method" size="h-4 w-8" />
                        <span>{{ $d->metode_nama }}</span>
                    </div>
                </td>
                <td class="p-3 font-extrabold">{{ \App\Support\Rupiah::format($d->nominal) }}</td>
                <td class="p-3 text-slate-500">{{ $d->tanggal_donasi }}</td>
                <td class="p-3"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $stClass }}">{{ $stLabel }}</span></td>
                <td class="whitespace-nowrap p-3 text-right">
                    <a href="{{ route('donasi.show', $d->id) }}" class="rounded-lg px-3 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">{{ __('Detail') }}</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="p-10 text-center text-slate-500">{{ __('Tidak ada donasi pada filter ini.') }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $donasis->links() }}</div>
@endsection
