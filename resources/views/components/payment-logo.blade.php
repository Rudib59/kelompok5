@props(['method' => null, 'size' => 'h-7 w-12'])

@php
    $slug = match ($method) {
        'shopeepay' => 'shopee-pay',
        default => $method,
    };
    $label = \App\Models\Donasi::METODE_PEMBAYARAN[$method]['nama'] ?? strtoupper((string) $method ?: 'Simulasi');
    $path = $slug ? public_path("images/payment-logos/{$slug}.svg") : null;
    $ada = $path && file_exists($path);
@endphp

@if ($ada)
    <img src="{{ asset("images/payment-logos/{$slug}.svg") }}"
         alt="{{ $label }}"
         loading="lazy"
         {{ $attributes->merge(['class' => "{$size} shrink-0 object-contain"]) }}>
@else
    <span {{ $attributes->merge(['class' => "{$size} inline-flex shrink-0 items-center justify-center rounded-md bg-slate-100 px-1.5 text-[10px] font-bold text-slate-600"]) }}>
        {{ strtoupper((string) $method ?: 'SIM') }}
    </span>
@endif
