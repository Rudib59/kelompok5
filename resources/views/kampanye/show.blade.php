@extends('layouts.galangkita')
@section('title', $kampanye->judul_tampil)

@section('content')
@php
    $bisaDonasi = auth()->user()?->hasAnyRole(['donatur', 'penggalang_dana']);
    $sisa = max(0, $kampanye->target_dana - (int) $kampanye->terkumpul);
    $kelebihan = max(0, (int) $kampanye->terkumpul - $kampanye->target_dana);
    $minimalDonasi = (int) config('galangkita.nominal.donasi_min');
@endphp

<a href="{{ route('kampanye.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700">&larr; {{ __('Semua kampanye') }}</a>

<div class="mt-4 grid gap-6 lg:grid-cols-3"
     x-data="{
        buka: {{ $errors->has('nominal') || $errors->has('kampanye_id') ? 'true' : 'false' }},
        nominal: '{{ (int) old('nominal', 90000) }}',
        batasMinimal: {{ $minimalDonasi }},
        nominalValid() {
            return /^\d+$/.test(String(this.nominal).trim())
                && Number(this.nominal) >= this.batasMinimal;
        }
     }"
     x-effect="document.body.classList.toggle('overflow-hidden', buka)"
     x-on:keydown.escape.window="buka = false">

    <div class="lg:col-span-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @if ($kampanye->gambar_url)
                <img src="{{ $kampanye->gambar_url }}" alt="" class="h-56 w-full object-cover sm:h-72">
            @else
                <div class="grid h-32 place-items-center bg-gradient-to-br from-teal-700 to-teal-900 text-white/90 sm:h-40">
                    <x-icon :name="match($kampanye->kategori->nama) { 'Pendidikan' => 'book', 'Kesehatan' => 'health', 'Lingkungan' => 'leaf', 'Kemanusiaan' => 'heart', default => 'drop' }" class="h-14 w-14 opacity-80" />
                </div>
            @endif

            <div class="p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-teal-700">{{ $kampanye->kategori->nama_tampil }}</span>

                    @if ($kampanye->lokasi)
                        <span class="text-sm text-slate-500">{{ $kampanye->lokasi }}</span>
                    @endif
                </div>

                <h1 class="mt-3 text-2xl font-extrabold leading-snug sm:text-3xl">{{ $kampanye->judul_tampil }}</h1>

                <p class="mt-1 text-slate-500">
                    {{ __('Digalang oleh') }}
                    <span class="font-semibold text-slate-700">{{ $kampanye->penggalang }}</span>
                    &middot; {{ __('sejak') }} {{ $kampanye->tahun_mulai }}
                    @if ($kampanye->batas_akhir)
                        &middot; {{ __('Batas akhir') }}: <span class="font-semibold text-slate-700">{{ $kampanye->batas_akhir->translatedFormat('j M Y') }}</span>
                    @endif
                </p>

                <x-progress :terkumpul="(int) $kampanye->terkumpul" :target="$kampanye->target_dana" class="mt-8" />

                <div class="mt-6 grid grid-cols-1 divide-y divide-slate-200 rounded-xl bg-slate-50 py-2 text-center sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:py-4">
                    <div class="px-2 py-2.5 sm:py-0">
                        <p class="text-lg font-extrabold sm:text-xl">{{ $kampanye->jumlah_donatur }}</p>
                        <p class="text-xs text-slate-500">{{ __('Donasi terverifikasi') }}</p>
                    </div>
                    <div class="px-2 py-2.5 sm:py-0">
                        <p class="text-lg font-extrabold sm:text-xl">{{ \App\Support\Rupiah::format($kampanye->target_dana) }}</p>
                        <p class="text-xs text-slate-500">{{ __('Target dana') }}</p>
                    </div>
                    <div class="px-2 py-2.5 sm:py-0">
                        <p class="text-lg font-extrabold sm:text-xl">{{ \App\Support\Rupiah::format($sisa) }}</p>
                        <p class="text-xs text-slate-500">{{ __('Masih dibutuhkan') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($kampanye->deskripsi_tampil)
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-extrabold">{{ __('Cerita kampanye') }}</h2>
                <p class="mt-3 leading-relaxed text-slate-700">{{ $kampanye->deskripsi_tampil }}</p>

                @if ($kampanye->sumber_nama)
                    <div class="mt-5 flex items-start gap-3 rounded-xl bg-slate-50 p-4 text-sm">
                        <x-icon name="link" class="mt-0.5 h-5 w-5 shrink-0 text-teal-700" />
                        <div>
                            <p class="font-bold">{{ __('Sumber informasi') }}</p>
                            <p class="text-slate-600">
                                {{ $kampanye->sumber_nama }}@if($kampanye->sumber_tanggal), {{ $kampanye->sumber_tanggal->translatedFormat('j F Y') }}@endif
                            </p>

                            @if ($kampanye->sumber_url)
                                <a href="{{ $kampanye->sumber_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block break-all font-semibold text-teal-700 hover:underline">{{ __('Buka laporan asli') }} &rarr;</a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-extrabold">{{ __('Donatur terbaru') }}</h2>

            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($kampanye->donasis as $d)
                    <li class="flex items-center gap-3 py-3">
                        @if ($d->donatur?->user?->foto)
                            <x-avatar :user="$d->donatur->user" ukuran="h-10 w-10 text-sm" />
                        @else
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-teal-100 font-bold text-teal-700">{{ strtoupper(mb_substr($d->donatur->nama, 0, 1)) }}</span>
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold">{{ mb_substr($d->donatur->nama, 0, 1) }}{{ str_repeat('*', max(2, min(8, mb_strlen($d->donatur->nama) - 1))) }}</p>
                            <p class="text-xs text-slate-500">{{ ($d->paid_at ?? $d->created_at)->diffForHumans() }}</p>
                        </div>

                        <p class="font-extrabold text-teal-700">{{ \App\Support\Rupiah::format($d->nominal) }}</p>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">{{ __('Belum ada donasi terverifikasi. Jadilah yang pertama!') }}</li>
                @endforelse
            </ul>
        </div>
    </div>

    <aside class="lg:sticky lg:top-24 lg:self-start">
        <div class="rounded-2xl border border-teal-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">{{ __('Terkumpul') }}</p>
            <p class="gk-serif text-3xl text-teal-800">{{ \App\Support\Rupiah::format((int) $kampanye->terkumpul) }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ __('dari target') }} {{ \App\Support\Rupiah::format($kampanye->target_dana) }}</p>

            @if ($kelebihan > 0)
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-900">
                    <p class="font-bold">{{ __('Target Tercapai!') }} (+{{ \App\Support\Rupiah::format($kelebihan) }})</p>
                    <p class="mt-1 leading-relaxed text-emerald-800">
                        {{ __('Kelebihan dana akan disalurkan untuk kebutuhan tambahan penerima manfaat yang sama ')}}
                    </p>
                </div>
            @endif

        @guest
            <a href="{{ route('login') }}" class="mt-5 block w-full rounded-xl gk-btn-gold py-3 text-center font-extrabold shadow-sm">
                {{ __('Login untuk berdonasi') }}
            </a>
        @else
            @if(auth()->user()->hasAnyRole(['donatur', 'penggalang_dana']))
                <button type="button" @click="buka = true" class="mt-5 block w-full rounded-xl gk-btn-gold py-3 text-center font-extrabold shadow-sm">
                    {{ __('Donasi sekarang') }}
                </button>
            @else
                <p class="mt-5 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">
                    {{ __('Akun :role tidak dapat berdonasi. Gunakan akun donatur untuk berdonasi.', ['role' => auth()->user()->getRoleNames()->first()]) }}
                </p>
            @endif
        @endguest
        </div>

        @can('kelola-kampanye')
            <a href="{{ route('admin.kampanye.edit', $kampanye) }}" class="mt-4 block rounded-xl border border-slate-200 bg-white py-3 text-center text-sm font-bold hover:bg-slate-50">
                {{ __('Ubah kampanye ini') }}
            </a>
        @endcan
    </aside>

    @if ($bisaDonasi)
        <div x-show="buka" x-cloak x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-900/55 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="judul-donasi">
            <form method="POST" action="{{ route('donasi.store') }}" x-on:click.outside="buka = false" x-transition
                  class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                @csrf

                <input type="hidden" name="kampanye_id" value="{{ $kampanye->id }}">

                <button type="button" x-on:click="buka = false" aria-label="{{ __('Tutup') }}"
                        class="absolute right-3 top-3 grid h-9 w-9 place-items-center rounded-full text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                    <x-icon name="x" class="h-5 w-5" />
                </button>

                <h2 id="judul-donasi" class="pr-10 text-lg font-extrabold">{{ __('Berdonasi sekarang') }}</h2>
                <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $kampanye->judul_tampil }}</p>

                <div class="mt-4 grid grid-cols-3 gap-2">
                    @foreach ([50000, 90000, 100000, 250000, 500000, 1000000] as $n)
                        <button type="button"
                                x-on:click="nominal = '{{ $n }}'; $nextTick(() => window.GK.revalidate($el.closest('form')))"
                                :class="Number(nominal) === {{ $n }} ? 'border-teal-700 bg-teal-50 text-teal-700' : 'border-slate-200 hover:bg-slate-50'"
                                class="rounded-xl border px-2 py-2 text-sm font-bold">
                            {{ $n >= 1000000 ? '1 ' . __('jt') : number_format($n / 1000, 0) . 'rb' }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-4">
                    <x-nominal name="nominal" model="nominal" :label="__('Nominal lainnya (Rp)')" large :preview="false" placeholder=""
                               :min="config('galangkita.nominal.donasi_min')" :max="config('galangkita.nominal.donasi_maks')" />

                    <p class="mt-1 text-xs text-slate-500">
                        {{ __('ui.nominal_minmaks', ['min' => \App\Support\Rupiah::format(config('galangkita.nominal.donasi_min')), 'max' => \App\Support\Rupiah::format(config('galangkita.nominal.donasi_maks'))]) }}
                    </p>

                    <p x-show="!nominalValid()" x-cloak role="alert"
                       class="mt-2 flex items-center gap-2 text-xs font-semibold text-red-600">
                        <x-icon name="alert" class="h-4 w-4 shrink-0" />
                        Donasi minimal {{ \App\Support\Rupiah::format($minimalDonasi) }}.
                    </p>
                </div>

                @php
                    $metodeGrup = [
                        __('Transfer Bank') => [
                            ['id' => 'bca', 'nama' => 'BCA VA'],
                            ['id' => 'bri', 'nama' => 'BRI VA'],
                            ['id' => 'bni', 'nama' => 'BNI VA'],
                            ['id' => 'mandiri', 'nama' => 'Mandiri VA'],
                        ],
                        __('E-Wallet') => [
                            ['id' => 'dana', 'nama' => 'DANA'],
                            ['id' => 'gopay', 'nama' => 'GoPay'],
                            ['id' => 'ovo', 'nama' => 'OVO'],
                            ['id' => 'shopeepay', 'nama' => 'ShopeePay'],
                        ],
                        __('QR Payment') => [
                            ['id' => 'qris', 'nama' => 'QRIS'],
                        ],
                    ];
                @endphp

                <div class="mt-4" x-data="{ metode: '{{ old('payment_method', 'bca') }}' }">
                    <p class="text-sm font-bold text-slate-700">{{ __('Metode Pembayaran') }}</p>
                    <input type="hidden" name="payment_method" :value="metode">

                    <div class="mt-2 max-h-52 space-y-3 overflow-y-auto pr-1">
                        @foreach ($metodeGrup as $grup => $items)
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $grup }}</p>
                                <div class="mt-1.5 grid grid-cols-2 gap-2">
                                    @foreach ($items as $item)
                                        <button type="button"
                                                @click="metode = '{{ $item['id'] }}'"
                                                :class="metode === '{{ $item['id'] }}' ? 'border-teal-700 bg-teal-50/70 ring-1 ring-teal-700' : 'border-slate-200 bg-white hover:bg-slate-50'"
                                                class="flex items-center gap-2.5 rounded-xl border p-2.5 text-left transition">
                                            <x-payment-logo :method="$item['id']" size="h-6 w-11" />
                                            <span class="min-w-0 flex-1 truncate text-xs font-bold text-slate-800">{{ $item['nama'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>



                <button type="submit"
                        :disabled="!nominalValid()"
                        :class="nominalValid()
                            ? 'gk-btn-gold shadow-sm cursor-pointer'
                            : 'bg-slate-300 text-slate-500 cursor-not-allowed shadow-none'"
                        class="mt-4 w-full rounded-xl py-3 font-extrabold transition-colors">
                    {{ __('Donasi') }}
                    <span x-text="/^\d+$/.test(String(nominal).trim()) ? window.GK.rp(String(nominal).trim()) : ''"></span>
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
