<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Donatur;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        ], [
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

        $user->assignRole('donatur');

        Donatur::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'no_telepon' => '-',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', __('Registrasi berhasil. Selamat datang di GalangKita!'));
    }
}
