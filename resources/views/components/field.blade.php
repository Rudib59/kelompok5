@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'v' => null])
@php
    $galat = $errors->first($name);
    // Aturan klien (data-v). Password baru otomatis memakai aturan 'password' lewat v="required|password".
    $kelas = 'w-full rounded-xl border p-3 text-sm focus:outline-none focus:ring-2 ' . ($galat ? 'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-200' : 'border-slate-200 focus:border-teal-500 focus:ring-teal-200');
@endphp
<div data-gk-field x-data="{ lihat: false, t: {{ \Illuminate\Support\Js::from(['tampil' => __('ui.tampilkan_sandi'), 'sembunyi' => __('ui.sembunyikan_sandi')]) }}, bhs: window.GK.locale }"
     x-on:gk-locale.window="bhs = window.GK.locale">
    <label for="{{ $name }}" class="block text-sm font-semibold text-stone-700">{{ $label }}</label>
    <div class="relative mt-1">
        @if ($type === 'password')
            <input id="{{ $name }}" name="{{ $name }}" :type="lihat ? 'text' : 'password'" @if($v) data-v="{{ $v }}" @endif
                   {{ $attributes->merge(['class' => $kelas . ' pr-12']) }}
                   @if($galat) aria-invalid="true" aria-describedby="{{ $name }}-galat" @endif>
            {{-- Ikon mata: terbuka = kata sandi terlihat, tertutup = tersembunyi. aria-label mengikuti bahasa aktif. --}}
            <button type="button" data-gk-keep x-on:click="lihat = !lihat"
                    class="absolute inset-y-0 right-2 my-auto grid h-8 w-8 place-items-center rounded-lg text-stone-500 hover:bg-teal-50 hover:text-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-300"
                    :aria-label="lihat ? window.GK.dict[bhs]['ui.sembunyikan_sandi'] : window.GK.dict[bhs]['ui.tampilkan_sandi']"
                    :aria-pressed="lihat.toString()"
                    :title="lihat ? window.GK.dict[bhs]['ui.sembunyikan_sandi'] : window.GK.dict[bhs]['ui.tampilkan_sandi']">
                <span x-show="lihat" x-cloak><x-icon name="eye" class="h-5 w-5" /></span>
                <span x-show="!lihat"><x-icon name="eye-off" class="h-5 w-5" /></span>
            </button>
        @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value ?? old($name) }}" @if($v) data-v="{{ $v }}" @endif
                   {{ $attributes->merge(['class' => $kelas]) }}
                   @if($galat) aria-invalid="true" aria-describedby="{{ $name }}-galat" @endif>
        @endif
    </div>
    @if ($galat)
        <p id="{{ $name }}-galat" role="alert" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600">
            <x-icon name="alert" class="mt-px h-4 w-4 shrink-0" /><span>{{ $galat }}</span>
        </p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
