<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // Diperlukan untuk membandingkan token

class PasswordController extends Controller
{
    // ... method lain ...

    /**
     * Memverifikasi OTP yang dikirim oleh pengguna.
     */
    public function verifyOtp(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        // 2. Cari data OTP di database berdasarkan email yang dikirim
        // Diasumsikan Anda punya tabel `password_reset_tokens`
        $passwordResetToken = DB::table('password_reset_tokens')
                                ->where('email', $request->email)
                                ->first();

        // 3. Logika Pengecekan
        if (!$passwordResetToken || !Hash::check($request->otp, $passwordResetToken->token)) {
            // JIKA OTP SALAH atau tidak ditemukan
            // ❌ Kembali ke halaman sebelumnya dengan pesan error.
            return back()->withErrors(['otp' => 'Kode OTP yang Anda masukkan tidak valid atau sudah kedaluwarsa.']);
        }
        
        // JIKA OTP BENAR
        // ✅ Hapus token OTP agar tidak bisa digunakan lagi
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Simpan token unik ke session untuk dibawa ke halaman ganti password
        // atau langsung redirect ke halaman ganti password dengan membawa email/token
        session(['email_for_password_reset' => $request->email]);
        
        // Redirect ke halaman untuk memasukkan password baru
        return redirect()->route('password.reset.form'); // Ganti dengan nama route form ganti password Anda
    }

    // ... method lain untuk menampilkan form ganti password dan menyimpannya ...
}