@php
    $uBell = auth()->user();
    $jumlahBelumDibaca = $uBell->unreadNotifications()->count();
    $notifTerbaru = $uBell->notifications()->latest()->take(6)->get();
@endphp

<div class="relative"
     x-data="{
        open: false,
        jumlah: {{ $jumlahBelumDibaca }},
        async segarkan() {
            try {
                const r = await fetch('{{ route('notifikasi.jumlah') }}', { headers: { 'Accept': 'application/json' } });
                if (r.ok) this.jumlah = (await r.json()).jumlah;
            } catch (e) {}
        }
     }"
     x-init="setInterval(() => segarkan(), 30000)"
     x-on:click.outside="open = false"
     x-on:keydown.escape.window="open = false">

    <button type="button" x-on:click="open = !open"
            class="relative grid h-10 w-10 place-items-center rounded-full text-stone-700 hover:bg-white"
            aria-label="{{ __('Notifikasi') }}" :aria-expanded="open.toString()">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
        </svg>
        <span x-show="jumlah > 0" x-cloak x-text="jumlah > 9 ? '9+' : jumlah"
              class="absolute -right-0.5 -top-0.5 grid h-5 min-w-[1.25rem] place-items-center rounded-full bg-red-600 px-1 text-[11px] font-bold leading-none text-white ring-2 ring-[#fbf7f0]"></span>
    </button>

    <div x-show="open" x-cloak x-transition
         class="fixed inset-x-3 top-16 z-50 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <p class="text-sm font-extrabold">{{ __('Notifikasi') }}</p>
            @if ($jumlahBelumDibaca > 0)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <button class="text-xs font-semibold text-teal-700 hover:underline">{{ __('Tandai semua dibaca') }}</button>
                </form>
            @endif
        </div>

        <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
            @forelse ($notifTerbaru as $n)
                <li>
                    <form method="POST" action="{{ route('notifikasi.buka', $n->id) }}">
                        @csrf
                        <button type="submit" class="flex w-full items-start gap-3 px-4 py-3 text-left hover:bg-slate-50">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n->read_at ? 'bg-transparent' : 'bg-teal-600' }}"></span>
                            <span class="min-w-0">
                                <span class="block text-sm {{ $n->read_at ? 'text-slate-600' : 'font-semibold text-slate-900' }}">{{ __($n->data['kunci'] ?? '', $n->data['param'] ?? []) }}</span>
                                <span class="mt-0.5 block text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</span>
                            </span>
                        </button>
                    </form>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-slate-500">{{ __('Belum ada notifikasi.') }}</li>
            @endforelse
        </ul>

        <a href="{{ route('notifikasi.index') }}" class="block border-t border-slate-100 px-4 py-2.5 text-center text-sm font-semibold text-teal-700 hover:bg-slate-50">
            {{ __('Lihat semua notifikasi') }}
        </a>
    </div>
</div>
