@extends('layouts.galangkita')
@section('title', 'Detail Donasi')

@section('content')
@php
    $status = $donasi->status_efektif;
    $statusLabel = match ($status) {
        'paid' => __('Berhasil'),
        'cancelled' => __('Dibatalkan'),
        default => __('Menunggu Pembayaran'),
    };
    $statusClass = match ($status) {
        'paid' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-rose-100 text-rose-800',
        default => 'bg-amber-100 text-amber-800',
    };
    $metode = $donasi->payment_method;
    $isOwner = auth()->id() === $donasi->donatur?->user_id;
@endphp

<div class="mx-auto max-w-xl">
    <a href="{{ route('donasi.riwayat') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700">&larr; {{ __('Kembali ke Riwayat Donasi') }}</a>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-teal-700 p-6 text-white">
            <div class="flex items-center justify-between gap-2">
                <p class="text-sm font-semibold text-teal-100">GalangKita &middot; {{ __('Pembayaran Simulasi') }}</p>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
            <p class="mt-2 text-3xl font-extrabold">{{ \App\Support\Rupiah::format($donasi->nominal) }}</p>
            <p class="mt-1 font-mono text-xs text-teal-100">{{ $donasi->order_id ?? $donasi->kode }}</p>
        </div>

        @if ($status === 'pending')
            <div class="border-b border-slate-100 bg-amber-50/60 p-6">
                <div class="flex items-center justify-center gap-2.5">
                    <x-payment-logo :method="$metode" size="h-6 w-11" />
                    <p class="text-sm font-bold text-slate-800">{{ __('Instruksi Pembayaran') }} ({{ $donasi->metode_nama }})</p>
                </div>

                <div class="mt-3 flex items-center justify-center gap-2 text-xs font-semibold text-amber-800"
                     x-data="{
                        deadline: {{ $donasi->created_at->addMinutes(15)->timestamp * 1000 }},
                        sisa: '15:00',
                        init() {
                            const tick = () => {
                                const diff = Math.max(0, Math.floor((this.deadline - Date.now()) / 1000));
                                const m = String(Math.floor(diff / 60)).padStart(2, '0');
                                const s = String(diff % 60).padStart(2, '0');
                                this.sisa = diff > 0 ? `${m}:${s}` : '00:00';
                            };
                            tick();
                            setInterval(tick, 1000);
                        }
                     }">
                    <span>{{ __('Batas waktu pembayaran') }}:</span>
                    <span class="rounded-lg bg-amber-100 px-2.5 py-1 font-mono font-bold text-amber-900" x-text="sisa"></span>
                </div>

                @if ($metode === 'qris')
                    <div class="mt-4 text-center">
                        <div id="qr-donasi" class="mx-auto grid h-[210px] w-[210px] place-items-center rounded-xl border border-slate-200 bg-white p-2"></div>
                        <p class="mt-2 font-mono text-xs font-bold text-slate-700">{{ $donasi->order_id ?? $donasi->kode }}</p>
                    </div>
                @elseif (in_array($metode, ['bca', 'bri', 'bni', 'mandiri'], true))
                    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4 text-center" x-data="{ salin: false }">
                        <p class="text-xs text-slate-500">{{ __('Nomor Virtual Account Simulasi') }}</p>
                        <div class="mt-1.5 flex items-center justify-center gap-2">
                            <p class="font-mono text-xl font-extrabold tracking-wider text-teal-800">{{ $donasi->payment_reference ?? $donasi->kode }}</p>
                            <button type="button"
                                    @click="navigator.clipboard.writeText(@js($donasi->payment_reference ?? $donasi->kode)); salin = true; setTimeout(() => salin = false, 2000)"
                                    class="rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-700 transition hover:bg-teal-100">
                                <span x-text="salin ? '{{ __('Tersalin!') }}' : '{{ __('Salin') }}'"></span>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4 text-center">
                        <p class="text-xs text-slate-500">{{ __('Kode Referensi E-Wallet Simulasi') }}</p>
                        <p class="mt-1 font-mono text-xl font-extrabold tracking-wider text-teal-800">{{ $donasi->payment_reference ?? $donasi->kode }}</p>
                    </div>
                @endif

                @if ($isOwner)
                    <div class="mt-4 flex flex-col gap-2 sm:flex-row" x-data="{ modalAksi: null }">
                        <button type="button" @click="modalAksi = 'bayar'"
                                class="flex-1 rounded-xl bg-teal-700 px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-teal-800">
                            {{ __('Konfirmasi Pembayaran') }}
                        </button>
                        <button type="button" @click="modalAksi = 'batal'"
                                class="rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-bold text-rose-700 transition hover:bg-rose-50">
                            {{ __('Batalkan Transaksi') }}
                        </button>

                        {{-- Modal Konfirmasi Kustom --}}
                        <template x-teleport="body">
                            <div x-show="modalAksi !== null" x-cloak x-transition.opacity
                                 class="fixed inset-0 z-50 grid place-items-center bg-slate-900/60 p-4"
                                 @keydown.escape.window="modalAksi = null">
                                <div @click.outside="modalAksi = null"
                                     class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
                                    <h3 class="text-lg font-extrabold text-slate-900"
                                        x-text="modalAksi === 'bayar' ? '{{ __('Konfirmasi Pembayaran') }}' : '{{ __('Batalkan Transaksi') }}'"></h3>
                                    <p class="mt-2 text-sm text-slate-600"
                                       x-text="modalAksi === 'bayar' ? '{{ __('Yakin ingin mengonfirmasi pembayaran donasi ini?') }}' : '{{ __('Yakin ingin membatalkan transaksi donasi ini?') }}'"></p>

                                    <div class="mt-5 flex justify-end gap-2">
                                        <button type="button" @click="modalAksi = null"
                                                class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-50">
                                            {{ __('Batal') }}
                                        </button>

                                        <form x-show="modalAksi === 'bayar'" method="POST" action="{{ route('donasi.simulasikan', $donasi) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">
                                                {{ __('Ya, Konfirmasi') }}
                                            </button>
                                        </form>

                                        <form x-show="modalAksi === 'batal'" method="POST" action="{{ route('donasi.batalkan', $donasi) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white hover:bg-rose-700">
                                                {{ __('Ya, Batalkan') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                @endif
            </div>
        @elseif ($status === 'paid')
            <div class="border-b border-slate-100 bg-emerald-50/60 p-6 text-center">
                <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                    <x-icon name="check" class="h-6 w-6" />
                </div>
                <p class="mt-3 text-base font-extrabold text-emerald-900">{{ __('Pembayaran Berhasil') }}</p>
                <p class="mt-1 text-xs text-emerald-700">{{ __('Terima kasih! Donasi Anda telah tercatat dan menambah dana kampanye.') }}</p>
                <a href="{{ route('kampanye.show', $donasi->kampanye_id) }}" class="mt-4 inline-block rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-teal-800">
                    {{ __('Kembali ke Kampanye') }}
                </a>
            </div>
        @else
            <div class="border-b border-slate-100 bg-rose-50/60 p-6 text-center">
                <p class="text-base font-extrabold text-rose-900">{{ __('Transaksi Dibatalkan') }}</p>
                <p class="mt-1 text-xs text-rose-700">{{ __('Transaksi ini telah dibatalkan dan tidak dapat dibayar.') }}</p>
                <a href="{{ route('kampanye.show', $donasi->kampanye_id) }}" class="mt-4 inline-block rounded-xl bg-slate-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800">
                    {{ __('Kembali ke Kampanye') }}
                </a>
            </div>
        @endif

        <dl class="divide-y divide-slate-100 px-6 text-sm">
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Donatur') }}</dt><dd class="text-right font-semibold">{{ $donasi->donatur->nama }}<br><span class="text-xs font-normal text-slate-500">{{ $donasi->donatur->email }}</span></dd></div>
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Kampanye') }}</dt><dd class="text-right font-semibold">{{ $donasi->kampanye->judul_tampil }}</dd></div>
            <div class="flex items-center justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Metode pembayaran') }}</dt><dd class="flex items-center gap-2 font-semibold"><x-payment-logo :method="$donasi->payment_method" size="h-5 w-9" /><span>{{ $donasi->metode_nama }}</span></dd></div>
            <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Tanggal donasi') }}</dt><dd class="font-semibold">{{ $donasi->tanggal_donasi }}</dd></div>
            <div class="flex items-center justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Status') }}</dt><dd><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusClass }}">{{ $statusLabel }}</span></dd></div>
            @if ($donasi->paid_at)
                <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Waktu pembayaran') }}</dt><dd class="font-semibold">{{ $donasi->paid_at->format('d/m/Y H:i') }}</dd></div>
            @elseif ($donasi->tanggal_verifikasi)
                <div class="flex justify-between gap-4 py-3"><dt class="text-slate-500">{{ __('Diverifikasi') }}</dt><dd class="font-semibold">{{ $donasi->tanggal_verifikasi }}</dd></div>
            @endif
        </dl>
    </div>
</div>
@endsection

@push('scripts')
@if ($status === 'pending' && $metode === 'qris')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('qr-donasi');
        if (!el || typeof QRCode === 'undefined') return;
        el.innerHTML = '';
        new QRCode(el, {
            text: @json('GALANGKITA-SIMULASI|' . ($donasi->order_id ?? $donasi->kode) . '|' . $donasi->nominal),
            width: 190, height: 190,
            correctLevel: QRCode.CorrectLevel.M,
        });
    });
</script>
@endif
@endpush
