{{-- Kamus terjemahan untuk skrip klien (validasi, aria-label). Sumbernya tetap lang/id.json dan lang/en.json. --}}
@php
    $kunciKlien = [
        'validasi.wajib', 'validasi.spasi', 'validasi.pilih', 'validasi.email', 'validasi.sandi_min',
        'validasi.sandi_kombinasi', 'validasi.konfirmasi', 'validasi.min', 'validasi.maks', 'validasi.digits',
        'validasi.telepon', 'validasi.url', 'validasi.angka', 'validasi.rentang', 'validasi.format',
        'validasi.file_tipe', 'validasi.file_ukuran', 'validasi.nominal_angka', 'validasi.nominal_positif',
        'validasi.nominal_rentang',
        'ui.tampilkan_sandi', 'ui.sembunyikan_sandi', 'ui.hapus_nominal', 'ui.hapus_isian',
    ];
    $kamus = [];
    foreach (['id', 'en'] as $bhs) {
        foreach ($kunciKlien as $kunci) {
            $kamus[$bhs][$kunci] = __($kunci, [], $bhs);
        }
    }
@endphp
<script>
    window.GK = {
        locale: @js(app()->getLocale()),
        dict: @js($kamus),
        langTag: { id: 'id-ID', en: 'en-US' },
        nominal: @js(config('galangkita.nominal')),
    };
</script>
