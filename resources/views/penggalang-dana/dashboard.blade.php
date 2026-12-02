<x-shell title="Dashboard Penggalang">
    @php
        $rp = fn ($n) => \App\Support\Rupiah::format($n);
        $statusPengajuan = $pengajuan?->status;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-teal-900">{{ __('Dashboard Penggalang Dana') }}</h1>
                <p class="mt-1 text-sm text-stone-600">
                    {{ __('Selamat datang,') }} {{ auth()->user()->name }}!
                    {{ __('Kelola kampanye penggalangan dana milikmu di sini.') }}
                </p>
            </div>

            <a href="{{ route('penggalang.kampanye.create') }}"
               class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">{{ __('+ Buat Kampanye') }}</a>
        </div>

        {{-- Status verifikasi identitas --}}
        @php
            $keadaan = $statusPengajuan ?? ($terverifikasi ? 'disetujui' : 'belum');
            $gaya = [
                'belum'     => ['border-amber-200 bg-amber-50', 'bg-amber-500', '!'],
                'menunggu'  => ['border-amber-200 bg-amber-50', 'bg-amber-500', '…'],
                'ditolak'   => ['border-red-200 bg-red-50', 'bg-red-500', '!'],
                'disetujui' => ['border-emerald-200 bg-emerald-50', 'bg-emerald-600', '✓'],
            ][$keadaan];
        @endphp

        <div class="flex flex-wrap items-center gap-4 rounded-2xl border p-5 shadow-sm {{ $gaya[0] }}">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-lg font-extrabold text-white {{ $gaya[1] }}">{{ $gaya[2] }}</span>

            <div class="min-w-0 flex-1">
                @if ($keadaan === 'belum')
                    <p class="font-bold text-amber-900">{{ __('Lengkapi data dirimu') }}</p>
                    <p class="mt-0.5 text-sm text-amber-800">{{ __('Isi NIK, foto KTP, nomor WhatsApp, dan alamat agar kamu bisa mengajukan kampanye.') }}</p>
                @elseif ($keadaan === 'menunggu')
                    <p class="font-bold text-amber-900">{{ __('Verifikasi identitas sedang diperiksa admin') }}</p>
                    <p class="mt-0.5 text-sm text-amber-800">{{ __('Kamu bisa mengajukan kampanye setelah disetujui.') }}</p>
                @elseif ($keadaan === 'ditolak')
                    <p class="font-bold text-red-900">{{ __('Verifikasi identitas ditolak') }}</p>
                    @if ($pengajuan?->catatan_admin)
                        <p class="mt-0.5 text-sm text-red-700">{{ $pengajuan->catatan_admin }}</p>
                    @endif
                @else
                    <p class="font-bold text-emerald-900">{{ __('Identitas terverifikasi') }}</p>
                    @if ($pengajuan?->diproses_pada)
                        <p class="mt-0.5 text-sm text-emerald-700">{{ __('Disetujui pada') }} {{ $pengajuan->diproses_pada->translatedFormat('d F Y') }}</p>
                    @endif
                @endif
            </div>

            @if (in_array($keadaan, ['belum', 'ditolak'], true))
                <a href="{{ route('pengajuan-penggalang-dana.create') }}"
                   class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">
                    {{ $keadaan === 'belum' ? __('Lengkapi sekarang') : __('Perbaiki data') }}
                </a>
            @endif
        </div>

        {{-- Ringkasan --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Total dana terkumpul') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-teal-800">{{ $rp($totalTerkumpul) }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Total donasi masuk') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-teal-800">{{ $totalDonasi }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Total Kampanye') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-teal-800">{{ $jumlahKampanye }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Menunggu persetujuan') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $menunggu }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Disetujui') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-green-600">{{ $disetujui }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">{{ __('Ditolak') }}</p>
                <p class="mt-2 text-3xl font-extrabold text-red-600">{{ $ditolak }}</p>
            </div>
        </div>

        {{-- Progress kampanye --}}
        <div>
            <h2 class="text-lg font-bold text-stone-800">{{ __('Progress kampanye') }}</h2>
            <p class="text-sm text-stone-500">{{ __('Daftar kampanye yang sudah kamu ajukan.') }}</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            @forelse ($kampanyesTerbaru as $kampanye)
                <div class="border-b border-stone-100 p-5 last:border-0">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-bold text-stone-800">{{ $kampanye->judul_tampil }}</h3>
                            <p class="mt-1 text-sm text-stone-500">{{ $kampanye->kategori?->nama_tampil ?? __('Tanpa kategori') }} · {{ __('Target') }} {{ $rp($kampanye->target_dana) }}</p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $kampanye->status === 'disetujui' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $kampanye->status === 'menunggu' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $kampanye->status === 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ __($kampanye->status) }}
                        </span>
                    </div>

                    @if ($kampanye->status === 'disetujui')
                        <x-progress :terkumpul="(int) ($kampanye->terkumpul ?? 0)" :target="(int) $kampanye->target_dana" class="mt-4" />
                    @elseif ($kampanye->status === 'ditolak' && $kampanye->catatan_admin)
                        <p class="mt-3 rounded-lg bg-red-50 p-2 text-xs text-red-600"><span class="font-bold">{{ __('Alasan penolakan:') }}</span> {{ $kampanye->catatan_admin }}</p>
                    @else
                        <p class="mt-3 text-xs text-stone-500">{{ __('Progress akan tampil setelah kampanye disetujui admin.') }}</p>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center">
                    <p class="font-semibold text-stone-700">{{ __('Belum ada kampanye.') }}</p>
                    <p class="mt-1 text-sm text-stone-500">{{ __('Mulai buat kampanye pertamamu untuk menggalang dana.') }}</p>
                </div>
            @endforelse
        </div>

        <div>
            <a href="{{ route('penggalang.kampanye.index') }}"
               class="text-sm font-bold text-teal-700 hover:text-teal-900">{{ __('Lihat Semua Kampanye →') }}</a>
        </div>

        {{-- Donasi terbaru --}}
        <div>
            <h2 class="text-lg font-bold text-stone-800">{{ __('Donasi terbaru') }}</h2>
            <p class="text-sm text-stone-500">{{ __('Donasi terverifikasi yang masuk ke kampanyemu.') }}</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            @forelse ($donasiTerbaru as $d)
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 p-4 last:border-0">
                    <div class="min-w-0">
                        <p class="font-semibold text-stone-800">{{ $d->donatur?->nama ?? __('Donatur') }}</p>
                        <p class="truncate text-xs text-stone-500">{{ $d->kampanye?->judul_tampil }} · {{ \Illuminate\Support\Carbon::parse($d->tanggal_donasi)->translatedFormat('d M Y') }}</p>
                    </div>
                    <p class="font-extrabold text-teal-700">{{ $rp($d->nominal) }}</p>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-stone-500">{{ __('Belum ada donasi masuk.') }}</div>
            @endforelse
        </div>
    </div>
</x-shell>
