@extends('layouts.galangkita')
@section('title', 'Notifikasi')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="flex items-center justify-between gap-3">
        <h1 class="text-3xl font-extrabold">{{ __('Notifikasi') }}</h1>
        @if (auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                <button class="rounded-lg px-3 py-1.5 text-sm font-semibold text-teal-700 hover:bg-teal-50">{{ __('Tandai semua dibaca') }}</button>
            </form>
        @endif
    </div>

    <ul class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @forelse ($notifikasis as $n)
            <li>
                <form method="POST" action="{{ route('notifikasi.buka', $n->id) }}">
                    @csrf
                    <button type="submit" class="flex w-full items-start gap-3 p-4 text-left hover:bg-slate-50">
                        <span class="mt-2 h-2 w-2 shrink-0 rounded-full {{ $n->read_at ? 'bg-transparent' : 'bg-teal-600' }}"></span>
                        <span class="min-w-0">
                            <span class="block {{ $n->read_at ? 'text-slate-600' : 'font-semibold text-slate-900' }}">{{ __($n->data['kunci'] ?? '', $n->data['param'] ?? []) }}</span>
                            <span class="mt-0.5 block text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</span>
                        </span>
                    </button>
                </form>
            </li>
        @empty
            <li class="p-10 text-center text-slate-500">{{ __('Belum ada notifikasi.') }}</li>
        @endforelse
    </ul>

    <div class="mt-4">{{ $notifikasis->links() }}</div>
</div>
@endsection
