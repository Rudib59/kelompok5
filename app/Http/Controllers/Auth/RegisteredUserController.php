<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Donatur;
use App\Models\User;
use App\Support\Notifikasi;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::min(8)->letters()->numbers()],
            // Hanya dua peran yang boleh dipilih sendiri. Admin/petugas tidak pernah bisa dipilih lewat form.
            'peran' => ['required', Rule::in(['donatur', 'penggalang_dana'])],
        ], [
            'peran.required' => __('Pilih salah satu peran.'),
            'peran.in' => __('Pilih salah satu peran.'),
            'name.required' => __('validasi.wajib'),
            'name.min' => __('validasi.min', ['min' => 3]),
            'name.max' => __('validasi.maks', ['max' => 255]),
            'email.required' => __('validasi.wajib'),
            'email.email' => __('validasi.email'),
            'email.unique' => __('Email sudah digunakan.'),
            'password.required' => __('validasi.wajib'),
            'password.confirmed' => __('validasi.konfirmasi'),
            'password.min' => __('validasi.sandi_min', ['min' => 8]),
            'password.letters' => __('validasi.sandi_kombinasi'),
            'password.numbers' => __('validasi.sandi_kombinasi'),
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Catat pilihan peran saat daftar. Donatur biasa tidak akan melihat apa pun soal penggalang dana.
        if ($request->peran === 'penggalang_dana') {
            $user->forceFill(['ingin_penggalang' => true])->save();
        }

        // Donatur: murni donatur. Penggalang dana: langsung punya menu penggalang, tetapi baru
        // bisa mengajukan kampanye setelah data diri dilengkapi dan disetujui admin.
        $user->assignRole($request->peran === 'penggalang_dana' ? 'penggalang_dana' : 'donatur');

        Donatur::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'no_telepon' => '-',
        ]);

        event(new Registered($user));

        Auth::login($user);

        if ($request->peran === 'penggalang_dana') {
            // Pengingat di lonceng navbar: lengkapi data diri agar bisa diverifikasi admin
            Notifikasi::kirim($user,
                'Lengkapi data dirimu (NIK, foto KTP, nomor WhatsApp, dan alamat) agar akunmu bisa diverifikasi sebagai penggalang dana.',
                [], route('pengajuan-penggalang-dana.create', [], false), 'peringatan');

            return redirect()->route('dashboard')
                ->with('success', __('Registrasi berhasil. Cek notifikasi untuk melengkapi data dirimu sebagai penggalang dana.'));
        }

        return redirect()->route('dashboard')
            ->with('success', __('Registrasi berhasil. Selamat datang di GalangKita!'));
    }
}
