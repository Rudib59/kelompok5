@extends('layouts.galangkita')
@section('title', 'Notifikasi')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold">{{ __('Notifikasi') }}</h1>
            <p class="mt-1 text-slate-600">{{ __('Semua pemberitahuan aktivitas akun Anda.') }}</p>
        </div>

        @if ($notifikasis->whereNull('read_at')->count() > 0)
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-2 text-sm font-semibold text-teal-700 transition hover:bg-teal-100">
                    {{ __('Tandai semua dibaca') }}
                </button>
            </form>
        @endif
    </div>

    <ul class="mt-6 space-y-3">
        @forelse ($notifikasis as $n)
            @php
                $belumDibaca = is_null($n->read_at);
                $pesan = ! empty($n->data['kunci'])
                    ? __($n->data['kunci'], $n->data['param'] ?? [])
                    : ($n->data['pesan'] ?? ($n->data['message'] ?? __('Notifikasi baru')));
            @endphp
            <li>
                <form method="POST" action="{{ route('notifikasi.buka', $n->id) }}">
                    @csrf
                    <button type="submit" class="flex w-full items-start gap-4 rounded-2xl border p-4 text-left shadow-sm transition hover:shadow-md {{ $belumDibaca ? 'border-teal-200 bg-teal-50/50' : 'border-slate-200 bg-white' }}">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $belumDibaca ? 'bg-teal-600' : 'bg-slate-300' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm {{ $belumDibaca ? 'font-bold text-slate-900' : 'font-medium text-slate-700' }}">{{ $pesan }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $n->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="text-xs font-semibold text-teal-700">{{ __('Buka') }} &rarr;</span>
                    </button>
                </form>
            </li>
        @empty
            <li class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="font-extrabold text-slate-700">{{ __('Belum ada notifikasi') }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ __('Notifikasi terbaru akan muncul di sini.') }}</p>
            </li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $notifikasis->links() }}</div>
</div>
@endsection
