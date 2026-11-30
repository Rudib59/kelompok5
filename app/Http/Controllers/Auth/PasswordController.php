<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::min(8)->letters()->numbers(), 'confirmed'],
        ], [
            'current_password.required' => __('validasi.wajib'),
            'current_password.current_password' => __('Kata sandi saat ini salah.'),
            'password.required' => __('validasi.wajib'),
            'password.confirmed' => __('validasi.konfirmasi'),
            'password.min' => __('validasi.sandi_min', ['min' => 8]),
            'password.letters' => __('validasi.sandi_kombinasi'),
            'password.numbers' => __('validasi.sandi_kombinasi'),
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
