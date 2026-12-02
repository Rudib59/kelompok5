<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Pengingat: memilih penggalang saat daftar tapi data identitas belum dikirim
        $user = $request->user();

        if ($user->perluLengkapiDataPenggalang()
            && ! $user->unreadNotifications()->where('data', 'like', '%pengajuan-penggalang-dana%')->exists()) {
            Notifikasi::kirim($user,
                'Lengkapi data dirimu (NIK, foto KTP, nomor WhatsApp, dan alamat) agar akunmu bisa diverifikasi sebagai penggalang dana.',
                [], route('pengajuan-penggalang-dana.create', [], false), 'peringatan');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
