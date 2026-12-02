{{-- Pop up notifikasi (alert): muncul 3 detik, bisa ditutup manual. --}}
@php
    $pesanStatus = [
        'profile-updated'        => __('Profil berhasil diperbarui.'),
        'password-updated'       => __('Kata sandi berhasil diperbarui.'),
        'verification-link-sent' => __('Tautan verifikasi baru telah dikirim.'),
    ];

    $toasts = [];

    if (session('success')) $toasts[] = ['m' => session('success'), 't' => 'success'];
    if (session('status'))  $toasts[] = ['m' => $pesanStatus[session('status')] ?? __(session('status')), 't' => 'success'];
    if (session('warning')) $toasts[] = ['m' => session('warning'), 't' => 'warning'];
    if (session('info'))    $toasts[] = ['m' => session('info'), 't' => 'info'];
    if (session('error'))   $toasts[] = ['m' => session('error'), 't' => 'error'];

    // Error validasi: cukup satu pop up (error pertama + jumlah sisanya), detail tetap di bawah tiap kolom.
    if ($errors->any()) {
        $sisa = $errors->count() - 1;
        $toasts[] = ['m' => $errors->first() . ($sisa > 0 ? " (+{$sisa})" : ''), 't' => 'error'];
    }
@endphp

<style>
    @keyframes gk-toast-bar { from { width: 100%; } to { width: 0%; } }
</style>

<div x-data="{
        items: [],
        durasi: 3000,
        add(d) {
            const id = Date.now() + Math.random();
            this.items.push({ id, m: d.m, t: d.t || 'success' });
            setTimeout(() => this.tutup(id), this.durasi);
        },
        tutup(id) { this.items = this.items.filter(i => i.id !== id); }
    }"
    x-on:toast.window="add($event.detail)"
    x-init="@foreach ($toasts as $t) add({ m: @js($t['m']), t: @js($t['t']) }); @endforeach"
    class="pointer-events-none fixed inset-x-0 top-4 z-[80] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6 lg:top-20"
    role="region" aria-live="polite">

    <template x-for="i in items" :key="i.id">
        <div x-transition
             role="alert"
             class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-xl text-sm font-semibold text-white shadow-lg"
             :class="{
                'bg-teal-700': i.t === 'success',
                'bg-red-600': i.t === 'error',
                'bg-amber-600': i.t === 'warning',
                'bg-slate-700': i.t === 'info'
             }">

            <div class="flex items-start gap-3 px-4 py-3">
                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-white/25 text-xs font-extrabold"
                      x-text="i.t === 'success' ? '✓' : (i.t === 'info' ? 'i' : '!')"></span>

                <span x-text="i.m" class="flex-1 break-words"></span>

                <button type="button"
                        x-on:click="tutup(i.id)"
                        class="-mr-1 grid h-6 w-6 shrink-0 place-items-center rounded-full text-lg leading-none opacity-80 hover:bg-white/20 hover:opacity-100"
                        aria-label="{{ __('Tutup') }}">&times;</button>
            </div>

            {{-- Bar sisa waktu 3 detik --}}
            <div class="h-1 bg-white/40" style="animation: gk-toast-bar 3s linear forwards;"></div>
        </div>
    </template>
</div>

<script>
    window.toast = (m, t = 'success') => {
        window.dispatchEvent(new CustomEvent('toast', { detail: { m, t } }));
    };
</script>
