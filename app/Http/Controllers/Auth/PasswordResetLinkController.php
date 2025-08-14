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
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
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
        $status = Password::sendResetLink($request->only('email'));

        // 3. Berikan respon berdasarkan hasil pengiriman email
        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        // PERBAIKAN: Kirimkan $token dan email ke view sebagai argumen kedua
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }
}