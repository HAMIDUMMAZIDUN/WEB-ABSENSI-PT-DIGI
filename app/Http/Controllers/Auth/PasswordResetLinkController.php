<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Tampilkan view untuk meminta link reset password.
     */
    public function create(): View
    {
        // Fungsi ini menampilkan formulir "Lupa Kata Sandi" (forgot-password)
        return view('auth.forgot-password');
    }

    /**
     * Tangani permintaan link reset password yang masuk.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi bahwa input email ada dan formatnya benar
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // 2. Kirim link reset menggunakan fitur bawaan Laravel
        // Laravel akan secara otomatis mengirim email ke alamat yang diminta
        $status = Password::sendResetLink($request->only('email'));

        // 3. Berikan respons berdasarkan hasil pengiriman email
        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    /**
     * Tampilkan view untuk formulir reset password.
     *
     * Metode ini menerima token dan email dari URL dan meneruskannya ke view.
     * Ini adalah bagian yang memperbaiki error "Undefined variable $token".
     */
   
public function showResetForm(Request $request, string $token): View
{
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->email
    ]);
}
}