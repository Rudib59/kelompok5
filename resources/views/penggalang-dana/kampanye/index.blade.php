@extends('layouts.galangkita')
@section('title', __('Kampanye Saya'))

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-3xl font-extrabold">{{ __('Kampanye Saya') }}</h1>
        <p class="mt-1 text-slate-600">{{ __('Pantau progress dan status persetujuan kampanyemu.') }}</p>
    </div>

    <a href="{{ route('penggalang.kampanye.create') }}"
       class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-teal-800">{{ __('+ Buat Kampanye') }}</a>
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[820px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="p-4">{{ __('Kampanye') }}</th>
                <th class="p-4">{{ __('Progress') }}</th>
                <th class="p-4">{{ __('Status') }}</th>
                <th class="p-4 text-right">{{ __('Aksi') }}</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
            @forelse ($kampanyes as $k)
                <tr class="hover:bg-slate-50">
                    <td class="p-4">
                        <p class="font-semibold text-slate-800">{{ $k->judul_tampil }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $k->kategori?->nama_tampil }} · {{ __('Target') }} {{ \App\Support\Rupiah::format($k->target_dana) }}
                        </p>

                        @if ($k->status === 'ditolak' && $k->catatan_admin)
                            <div class="mt-2 max-w-xs rounded-lg bg-red-50 p-2 text-xs text-red-600">
                                <span class="font-bold">{{ __('Alasan penolakan:') }}</span> {{ $k->catatan_admin }}
                            </div>
                        @endif
                    </td>

                    <td class="w-64 p-4">
                        @if ($k->status === 'disetujui')
                            <x-progress :terkumpul="(int) ($k->terkumpul ?? 0)" :target="(int) $k->target_dana" />
                        @else
                            <span class="text-xs text-slate-400">{{ __('Belum tayang') }}</span>
                        @endif
                    </td>

                    <td class="p-4">
                        @if ($k->status === 'menunggu')
                            <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">{{ __('Menunggu') }}</span>
                        @elseif ($k->status === 'disetujui')
                            <span class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-700">{{ __('Disetujui') }}</span>
                        @elseif ($k->status === 'ditolak')
                            <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold text-red-700">{{ __('Ditolak') }}</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">{{ ucfirst($k->status ?? '-') }}</span>
                        @endif
                    </td>

                    <td class="whitespace-nowrap p-4 text-right">
                        @if ($k->status === 'disetujui')
                            <a href="{{ route('kampanye.show', $k->id) }}" class="mr-3 text-xs font-semibold text-teal-700 hover:text-teal-900">{{ __('Lihat') }}</a>
                        @endif

                        <a href="{{ route('penggalang.kampanye.edit', $k) }}"
                           class="mr-3 text-xs font-semibold text-blue-600 hover:text-blue-800">{{ __('Ubah') }}</a>

                        <button type="button"
                                x-data
                                x-on:click="$dispatch('konfirmasi', { action: '{{ route('penggalang.kampanye.destroy', $k) }}', nama: @js($k->judul_tampil) })"
                                class="text-xs font-semibold text-red-600 hover:text-red-800">{{ __('Hapus') }}</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">{{ __('Belum ada kampanye.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $kampanyes->links() }}
</div>
@endsection
