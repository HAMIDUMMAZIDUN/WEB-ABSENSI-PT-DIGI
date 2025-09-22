<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan model User diimpor

class PasswordController extends Controller
{
    /**
     * Menampilkan form untuk meminta reset password (biasanya halaman input email).
     */
    public function forgot()
    {
        return view('auth.forgot-password'); // Ganti dengan path view Anda
    }

    /**
     * Mengirimkan OTP (atau token reset) ke email pengguna.
     */
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $email = $request->email;
        $otp = rand(100000, 999999); // Menghasilkan OTP 6 digit
        $hashedOtp = Hash::make($otp);
        
        // Simpan email dan OTP ke tabel password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => $hashedOtp, 'created_at' => now()]
        );
        
        // TODO: Kirim email berisi OTP ke pengguna.
        // Anda perlu mengimplementasikan logika pengiriman email di sini.

        return back()->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }

    /**
     * Memverifikasi OTP yang dikirim oleh pengguna.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        $passwordResetToken = DB::table('password_reset_tokens')
                                ->where('email', $request->email)
                                ->first();

        if (!$passwordResetToken || !Hash::check($request->otp, $passwordResetToken->token)) {
            return back()->withErrors(['otp' => 'Kode OTP yang Anda masukkan tidak valid atau sudah kedaluwarsa.']);
        }
        
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Simpan email ke session
        session(['email_for_password_reset' => $request->email]);
        
        return redirect()->route('password.reset.form');
    }

    /**
     * Menampilkan form untuk memasukkan password baru.
     */
    public function resetForm()
    {
        if (!session('email_for_password_reset')) {
            return redirect()->route('forgot-password');
        }
        
        return view('auth.reset-password'); // Ganti dengan path view Anda
    }

    /**
     * Menangani proses pembaruan password pengguna.
     */
    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        // Hapus email dari session setelah berhasil diupdate
        session()->forget('email_for_password_reset');

        return redirect()->route('login')->with('status', 'Password Anda telah berhasil diubah!');
    }
}