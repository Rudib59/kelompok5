@props(['name' => 'nominal', 'label', 'min', 'max', 'value' => null, 'model' => null, 'large' => false, 'preview' => true,
        'labelClass' => 'block text-sm font-semibold', 'inputClass' => null, 'boxClass' => 'mt-1', 'placeholder' => null, 'bintang' => false])
{{--
    Kolom nominal: teks angka (bukan type=number, jadi tidak ada kontrol gulir naik/turun).
    Tombol/ikon "x" mengosongkan isian. Pratinjau mengikuti format bahasa aktif (Rp1.000.000 / Rp1,000,000).
    $model: nama variabel Alpine milik induk (mis. "nominal"); bila kosong, memakai state lokal.
--}}
@php
    $galat = $errors->first($name);
    $nilai = old($name, $value);
    $m = $model ?: 'v';
    $dasar = $inputClass ?? ('w-full rounded-xl border p-3 focus:outline-none focus:ring-2 ' . ($large ? 'text-lg font-extrabold ' : 'text-sm ') . 'border-slate-200 focus:border-teal-500 focus:ring-teal-200');
    $kelasInput = trim($dasar . ' pr-11' . ($galat ? ' !border-red-400' : ''));
@endphp
<div data-gk-field class="block"
     x-data="{ bhs: window.GK.locale @unless($model), v: @js((string) ($nilai ?? '')) @endunless }"
     x-on:gk-locale.window="bhs = window.GK.locale">
    <label for="{{ $name }}" class="{{ $labelClass }}">{{ $label }}@if($bintang)<span class="text-red-500">*</span>@endif</label>
    <div class="relative {{ $boxClass }}">
        <input x-ref="isi" id="{{ $name }}" name="{{ $name }}" type="text" inputmode="numeric" autocomplete="off"
               data-gk-nominal data-v="required|nominal" data-min="{{ $min }}" data-max="{{ $max }}"
               placeholder="{{ $placeholder ?? __('ui.nominal_placeholder') }}"
               x-model="{{ $m }}" @unless($model) value="{{ $nilai }}" @endunless
               {{ $attributes->merge(['class' => $kelasInput]) }}
               @if($galat) aria-invalid="true" aria-describedby="{{ $name }}-galat" @endif>
        <button type="button" data-gk-keep x-show="String({{ $m }} ?? '') !== ''" x-cloak x-on:click="{{ $m }} = ''; $nextTick(() => { window.GK.revalidate($refs.isi.form); $refs.isi.focus(); })"
                class="absolute inset-y-0 right-2 my-auto grid h-8 w-8 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-300"
                :aria-label="window.GK.dict[bhs]['ui.hapus_nominal']" :title="window.GK.dict[bhs]['ui.hapus_nominal']">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
    @if ($preview)
        <p class="mt-1 min-h-[1rem] text-xs text-slate-500"
           x-text="bhs && /^\d+$/.test(String({{ $m }} ?? '').trim()) ? '= ' + window.GK.rp(String({{ $m }}).trim()) : ''"></p>
    @endif
    @if ($galat)
        <p id="{{ $name }}-galat" role="alert" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600">
            <x-icon name="alert" class="mt-px h-4 w-4 shrink-0" /><span>{{ $galat }}</span>
        </p>
    @endif
</div>
