<x-guest-layout>
    <h1 class="text-2xl font-extrabold">{{ __('Buat akun baru') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('Pilih peranmu, lalu isi data akun.') }}</p>

    <form method="POST" action="{{ route('register') }}" novalidate class="mt-6 space-y-4">
        @csrf
        <fieldset>
            <legend class="mb-2 text-sm font-semibold text-slate-700">{{ __('Daftar sebagai') }}</legend>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['donatur', 'Donatur'],
                    ['penggalang_dana', 'Penggalang Dana'],
                ] as [$nilai, $judul])
                    <label class="cursor-pointer">
                        <input type="radio" name="peran" value="{{ $nilai }}" class="peer sr-only" @checked(old('peran', 'donatur') === $nilai)>
                        <span class="block rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-sm font-bold text-slate-700 transition hover:border-teal-300 peer-checked:border-teal-600 peer-checked:bg-teal-50 peer-checked:text-teal-800 peer-checked:ring-2 peer-checked:ring-teal-200 peer-focus-visible:ring-2 peer-focus-visible:ring-teal-400">
                            {{ __($judul) }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('peran')
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
            @enderror
        </fieldset>

        <x-field name="name" v="required|min=3|max=255" :label="__('Nama lengkap')" autocomplete="name" autofocus />
        <x-field name="email" type="email" v="required|email" :label="__('Email')" autocomplete="username" placeholder="nama@gmail.com" />
        <x-field name="password" type="password" v="required|password" :label="__('Kata sandi')" autocomplete="new-password" :hint="__('Minimal 8 karakter, kombinasi huruf dan angka.')" />
        <x-field name="password_confirmation" type="password" v="required|match=password" :label="__('Ulangi kata sandi')" autocomplete="new-password" />

        <button class="w-full rounded-xl gk-btn-gold py-3 font-extrabold">{{ __('Daftar') }}</button>
    </form>

    <x-google-button />

    <p class="mt-6 text-center text-sm text-slate-500">{{ __('Sudah punya akun?') }}
        <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:underline">{{ __('Masuk') }}</a></p>
</x-guest-layout>
