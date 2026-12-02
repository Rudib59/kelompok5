@extends('layouts.galangkita')
@section('title', 'Kelola Pengguna')

@section('content')
@php
    $aktor = auth()->user();
    $isSuper = $aktor->hasRole('super_admin');
    $warna = [
        'super_admin'     => 'bg-rose-50 text-rose-700',
        'admin'           => 'bg-violet-50 text-violet-700',
        'petugas'         => 'bg-sky-50 text-sky-700',
        'penggalang_dana' => 'bg-amber-50 text-amber-700',
        'donatur'         => 'bg-teal-50 text-teal-700',
    ];
    $roleAktif = request('role');
@endphp

<h1 class="text-3xl font-extrabold">{{ __('Pengguna & Role') }}</h1>
<p class="mt-1 text-slate-600">
    @if ($isSuper)
        {{ __('Sebagai Super Admin, kamu bisa mengatur semua role, termasuk Admin.') }}
    @else
        {{ __('Admin mengatur role petugas, penggalang dana, dan donatur. Role Admin hanya bisa diberikan oleh Super Admin.') }}
    @endif
</p>

{{-- Ringkasan per role (klik untuk memfilter) --}}
<div class="mt-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.pengguna.index', array_filter(['q' => request('q')])) }}"
       class="rounded-full border px-3.5 py-1.5 text-sm font-semibold {{ $roleAktif ? 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' : 'border-teal-700 bg-teal-700 text-white' }}">
        {{ __('Semua') }} <span class="ml-1 font-extrabold">{{ $total }}</span>
    </a>
    @foreach ($urutanRole as $r)
        <a href="{{ route('admin.pengguna.index', array_filter(['q' => request('q'), 'role' => $r])) }}"
           class="rounded-full border px-3.5 py-1.5 text-sm font-semibold {{ $roleAktif === $r ? 'border-teal-700 bg-teal-700 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            {{ __($r) }} <span class="ml-1 font-extrabold">{{ $ringkasan[$r] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.pengguna.index') }}" class="mt-4 flex max-w-md gap-2" role="search">
    @if ($roleAktif)<input type="hidden" name="role" value="{{ $roleAktif }}">@endif
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari nama atau email...') }}"
           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-200">
    <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">{{ __('Cari') }}</button>
</form>

<div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[560px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="p-3">{{ __('Pengguna') }}</th><th class="p-3">{{ __('Role') }}</th><th class="p-3">{{ __('Ubah role') }}</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($users as $u)
            <tr class="hover:bg-slate-50">
                <td class="p-3">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-teal-700 font-bold text-white">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                        <div><p class="font-semibold">{{ $u->name }} @if ($u->id === $aktor->id) <span class="text-xs font-normal text-slate-400">{{ __('(kamu)') }}</span> @endif</p><p class="text-xs text-slate-500">{{ $u->email }}</p></div>
                    </div>
                </td>
                <td class="p-3">
                    @foreach ($u->roles as $r)
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $warna[$r->name] ?? 'bg-slate-100 text-slate-700' }}">{{ __($r->name) }}</span>
                    @endforeach
                </td>
                <td class="p-3">
                    @can('kelola-role')
                        @if ($u->id === $aktor->id)
                            <span class="text-xs text-slate-400">{{ __('Tidak dapat mengubah akun sendiri') }}</span>
                        @elseif (! $isSuper && $u->hasAnyRole(['admin', 'super_admin']))
                            <span class="text-xs text-slate-400">{{ __('Hanya Super Admin') }}</span>
                        @else
                            <form method="POST" action="{{ route('admin.pengguna.role', $u) }}">
                                @csrf
                                @method('PATCH')
                                <select name="role" data-awal="{{ $u->roles->first()?->name }}"
                                        onchange="if (confirm(@js(__('Yakin mengubah role pengguna ini?')))) { this.form.submit() } else { this.value = this.dataset.awal }"
                                        class="rounded-lg border border-slate-200 py-2 pl-3 pr-9 text-sm font-semibold focus:border-teal-500 focus:ring-teal-200">
                                    @foreach ($rolesBoleh as $r)
                                        <option value="{{ $r }}" @selected($u->hasRole($r))>{{ __($r) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="p-8 text-center text-slate-500">{{ __('Pengguna tidak ditemukan.') }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
