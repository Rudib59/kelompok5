@props(['title' => 'GalangKita', 'flush' => false])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __($title) }} | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.gk-base')
    <style>
        .gk-hero {
            background: radial-gradient(700px 380px at 90% -10%, rgba(255,138,101,.45) 0%, transparent 60%),
                        radial-gradient(600px 320px at 0% 110%, rgba(45,212,191,.28) 0%, transparent 60%),
                        linear-gradient(150deg, #042f2e 0%, #0f5d57 60%, #0f766e 100%);
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-[#fbf7f0] text-stone-800 antialiased">

@php
    // [label, rute, izin, pola rute aktif]  (teks saja; label diterjemahkan lewat lang/*.json)
    $menu = [
        ['Kampanye', 'kampanye.index', 'lihat-daftar-kampanye', 'kampanye.*'],
        ['Dashboard', 'admin.dashboard', 'akses-dashboard-admin', 'admin.dashboard'],
        ['Dashboard', 'petugas.dashboard', 'akses-dashboard-petugas', 'petugas.dashboard'],
        ['Dashboard Penggalang', 'penggalang.dashboard', 'akses-dashboard-penggalang-dana', 'penggalang.dashboard'],
        ['Kelola Kampanye', 'admin.kampanye.index', 'kelola-kampanye', 'admin.kampanye.*'],
        ['Kampanye Saya', 'penggalang.kampanye.index', 'kelola-kampanye-sendiri', 'penggalang.kampanye.*'],
        ['Donasi', 'donasi.index', 'kelola-donasi', 'donasi.index'],
        ['Riwayat Donasi', 'donasi.riwayat', 'lihat-riwayat-donasi-sendiri', 'donasi.riwayat'],
        ['Laporan', 'laporan.index', 'lihat-laporan', 'laporan.*'],
        ['Pengguna', 'admin.pengguna.index', 'kelola-pengguna', 'admin.pengguna.*'],
        ['Pengajuan Penggalang Dana', 'admin.pengajuan-penggalang-dana.index', 'kelola-pengajuan-penggalang-dana', 'admin.pengajuan-penggalang-dana.*'],
        ['Ajukan Jadi Penggalang', 'pengajuan-penggalang-dana.create', 'mengajukan-permohonan-penggalang-dana', 'pengajuan-penggalang-dana.*'],
    ];
@endphp

@auth
@php
    $u = auth()->user();
    $itemMenu = collect($menu)->filter(fn ($m) => $u->can($m[2]) && ($m[1] !== 'pengajuan-penggalang-dana.create' || ! $u->hasRole('penggalang_dana')));
@endphp

{{-- NAVBAR (pengguna masuk): semua menu ada di sini; kotak putih akun hanya berisi "Profil" --}}
<header class="gk-header sticky top-0 z-40 border-b border-teal-900/10 backdrop-blur" x-data="{ drawer: false }" x-on:keydown.escape.window="drawer = false">
    <div class="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 sm:px-6">
        <button type="button" x-on:click="drawer = !drawer" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-stone-700 hover:bg-teal-50 lg:hidden"
                :aria-expanded="drawer.toString()" aria-controls="gk-drawer" aria-label="{{ __('Menu utama') }}">
            <x-icon name="menu" class="h-6 w-6" />
        </button>

        <a href="{{ route('beranda') }}" class="gk-serif flex shrink-0 items-center gap-2 text-xl tracking-tight text-teal-800">
            <span class="grid h-9 w-9 place-items-center rounded-xl gk-btn-gold">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 2.6 5 6 5c2 0 3.3 1 4 2.2C10.700 6 12 5 14 5c3.400 0 5.100 3.400 3.600 6.800C19.500 16.400 12 21 12 21z"/></svg>
            </span>
            <span class="hidden sm:inline">GalangKita</span>
        </a>

        @can('lihat-daftar-kampanye')
            <form action="{{ route('kampanye.index') }}" method="GET" role="search" class="relative ml-2 hidden min-w-0 max-w-xs flex-1 md:block">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari kampanye...') }}" aria-label="{{ __('Cari kampanye...') }}"
                       class="w-full rounded-full border border-stone-200 bg-white py-2 pl-10 pr-4 text-sm shadow-sm placeholder:text-stone-400 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-200">
            </form>
        @endcan

        <div class="ml-auto flex shrink-0 items-center gap-2">
            <x-lang-switch />

            <form id="gk-logout" method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                @csrf
                <button type="submit" class="gk-nav-link">{{ __('Keluar') }}</button>
            </form>

            {{-- Kotak putih akun: hanya "Profil" --}}
            <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape.window="open = false">
                <button type="button" x-on:click="open = !open" :aria-expanded="open.toString()" aria-haspopup="menu" aria-label="{{ __('ui.menu_akun') }}"
                        class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 hover:bg-teal-50">
                    <x-avatar :user="$u" />
                    <span class="hidden max-w-[8rem] truncate text-sm font-semibold xl:block">{{ $u->name }}</span>
                    <svg class="h-4 w-4 text-stone-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor"><path d="M5.2 7.5 10 12.300l4.800-4.800 1.200 1.200-6 6-6-6z"/></svg>
                </button>
                <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-44 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg" role="menu">
                    <a href="{{ route('profile.edit') }}" role="menuitem" class="block px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">{{ __('Profil') }}</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu utama (layar lebar): teks saja, baris boleh membungkus agar tidak rusak saat panjang teks berubah --}}
    <nav class="hidden border-t border-teal-900/5 lg:block" aria-label="{{ __('Menu utama') }}">
        <div class="mx-auto max-w-6xl px-6">
            <div class="gk-nav-list">
                @foreach ($itemMenu as [$label, $rute, $izin, $pola])
                    <a href="{{ route($rute) }}" class="gk-nav-link" @if(request()->routeIs($pola)) aria-current="page" @endif>{{ __($label) }}</a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- Menu seluler --}}
    <div id="gk-drawer" x-show="drawer" x-cloak class="gk-nav-drawer max-h-[calc(100vh-4rem)] overflow-y-auto border-t border-teal-900/10 px-4 pb-4 pt-3 lg:hidden">
        @can('lihat-daftar-kampanye')
            <form action="{{ route('kampanye.index') }}" method="GET" role="search" class="relative mb-2 md:hidden">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari kampanye...') }}" aria-label="{{ __('Cari kampanye...') }}"
                       class="w-full rounded-full border border-stone-200 bg-white py-2 pl-10 pr-4 text-sm placeholder:text-stone-400 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-200">
            </form>
        @endcan
        <div class="flex flex-col">
            @foreach ($itemMenu as [$label, $rute, $izin, $pola])
                <a href="{{ route($rute) }}" class="gk-nav-link py-3" @if(request()->routeIs($pola)) aria-current="page" @endif><span class="relative">{{ __($label) }}</span></a>
            @endforeach
            <a href="{{ route('profile.edit') }}" class="gk-nav-link py-3" @if(request()->routeIs('profile.*')) aria-current="page" @endif>{{ __('Profil') }}</a>
            <button type="submit" form="gk-logout" class="gk-nav-link py-3 text-left">{{ __('Keluar') }}</button>
        </div>
    </div>
</header>
@else
{{-- Pengunjung (belum login): navbar atas --}}
<header class="gk-header sticky top-0 z-40 border-b border-teal-100 text-stone-800 backdrop-blur" x-data="{ menu: false }" x-on:keydown.escape.window="menu = false">
    <div class="mx-auto flex h-16 max-w-6xl items-center gap-4 px-4 sm:px-6">
        <a href="{{ route('beranda') }}" class="gk-serif flex shrink-0 items-center gap-2 text-xl tracking-tight text-teal-800">
            <span class="grid h-9 w-9 place-items-center rounded-xl gk-btn-gold">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 2.6 5 6 5c2 0 3.3 1 4 2.2C10.700 6 12 5 14 5c3.400 0 5.100 3.400 3.600 6.800C19.500 16.400 12 21 12 21z"/></svg>
            </span>
            GalangKita
        </a>

        <nav class="gk-nav-list ml-4 hidden md:flex" aria-label="{{ __('Menu utama') }}">
            <a href="{{ route('beranda') }}" class="gk-nav-link" @if(request()->routeIs('beranda')) aria-current="page" @endif>{{ __('Beranda') }}</a>
            <a href="{{ route('kampanye.index') }}" class="gk-nav-link" @if(request()->routeIs('kampanye.*')) aria-current="page" @endif>{{ __('Kampanye') }}</a>
            <a href="{{ route('tentang') }}" class="gk-nav-link" @if(request()->routeIs('tentang')) aria-current="page" @endif>{{ __('Tentang') }}</a>
        </nav>

        <div class="ml-auto flex shrink-0 items-center gap-3">
            <x-lang-switch />
            <a href="{{ route('login') }}" class="gk-nav-link hidden sm:inline-flex" @if(request()->routeIs('login')) aria-current="page" @endif>{{ __('Masuk') }}</a>
            <a href="{{ route('register') }}" class="rounded-lg gk-btn-gold px-4 py-2 text-sm font-bold shadow-sm">{{ __('Daftar') }}</a>
            <button type="button" class="grid h-10 w-10 place-items-center rounded-lg text-stone-700 hover:bg-teal-50 md:hidden" x-on:click="menu = !menu"
                    :aria-expanded="menu.toString()" aria-label="{{ __('Menu utama') }}">
                <x-icon name="menu" class="h-6 w-6" />
            </button>
        </div>
    </div>

    <div x-show="menu" x-cloak class="gk-nav-drawer border-t border-teal-100 px-4 py-3 md:hidden">
        <div class="flex flex-col">
            <a href="{{ route('beranda') }}" class="gk-nav-link py-3" @if(request()->routeIs('beranda')) aria-current="page" @endif>{{ __('Beranda') }}</a>
            <a href="{{ route('kampanye.index') }}" class="gk-nav-link py-3" @if(request()->routeIs('kampanye.*')) aria-current="page" @endif>{{ __('Kampanye') }}</a>
            <a href="{{ route('tentang') }}" class="gk-nav-link py-3" @if(request()->routeIs('tentang')) aria-current="page" @endif>{{ __('Tentang') }}</a>
            <a href="{{ route('login') }}" class="gk-nav-link py-3" @if(request()->routeIs('login')) aria-current="page" @endif>{{ __('Masuk') }}</a>
        </div>
    </div>
</header>
@endauth

<main class="flex-1">
    @if ($flush)
        {{ $slot }}
    @else
        <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6">{{ $slot }}</div>
    @endif
</main>

<footer class="mt-12 bg-teal-950 text-teal-100/70">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm sm:flex-row sm:px-6">
        <p><span class="gk-serif text-lg text-orange-300">GalangKita</span> &middot; {{ __('Portal penggalangan dana sosial') }}</p>
        <p>&copy; {{ date('Y') }} GalangKita &middot; <a href="{{ route('tentang') }}" class="hover:text-white hover:underline">{{ __('Tentang') }}</a></p>
    </div>
</footer>

<div x-data="{ items: [], add(d) { const id = Date.now() + Math.random(); this.items.push({ id, m: d.m, t: d.t || 'success' }); setTimeout(() => this.items = this.items.filter(i => i.id !== id), 4500); } }"
     x-on:toast.window="add($event.detail)"
     x-init="@if (session('success')) add({ m: @js(session('success')), t: 'success' }); @endif @if (session('error')) add({ m: @js(session('error')), t: 'error' }); @endif @foreach ($errors->all() as $e) add({ m: @js($e), t: 'error' }); @endforeach"
     class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6">
    <template x-for="i in items" :key="i.id">
        <div x-transition class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-white shadow-lg"
             :class="i.t === 'error' ? 'bg-red-600' : 'bg-teal-700'">
            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-white/25 text-xs font-extrabold" x-text="i.t === 'error' ? '!' : 'OK'"></span>
            <span x-text="i.m" class="flex-1"></span>
            <button type="button" x-on:click="items = items.filter(x => x.id !== i.id)" class="opacity-70 hover:opacity-100">&times;</button>
        </div>
    </template>
</div>

<div x-data="{ open: false, action: '', nama: '', cb: null,
               buka(d) { this.open = true; this.action = d.action || ''; this.nama = d.nama || ''; this.cb = d.cb || null; },
               ya() { if (this.cb) { this.cb(); this.open = false; } else { this.$refs.f.submit(); } } }"
     x-on:konfirmasi.window="buka($event.detail)" x-on:keydown.escape.window="open = false"
     x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4" x-transition.opacity>
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" x-on:click.outside="open = false">
        <div class="mb-4 grid h-12 w-12 place-items-center rounded-full bg-red-100 text-red-600">
            <x-icon name="trash" class="h-6 w-6" />
        </div>
        <h3 class="text-lg font-extrabold">{{ __('Hapus kampanye ini?') }}</h3>
        <p class="mt-1 text-sm text-slate-600">&ldquo;<span x-text="nama" class="font-semibold"></span>&rdquo; {{ __('akan dihapus permanen beserta donasi di dalamnya.') }}</p>
        <form x-ref="f" method="POST" :action="action" class="mt-6 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <button type="button" x-on:click="open = false" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('Batal') }}</button>
            <button type="button" x-on:click="ya()" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-700">{{ __('Ya, hapus') }}</button>
        </form>
    </div>
</div>

<script>
    window.toast = (m, t = 'success') => window.dispatchEvent(new CustomEvent('toast', { detail: { m, t } }));
</script>
</body>
</html>
