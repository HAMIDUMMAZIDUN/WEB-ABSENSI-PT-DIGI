<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        $otp = rand(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now()
            ]
        );

        Mail::to($request->email)->send(new SendOtpMail($otp));

        session(['email_for_verify' => $request->email]);

        return redirect()->route('password.verify.form')
                         ->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }

    public function showVerifyForm()
    {
        if (!session('email_for_verify')) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp', ['email' => session('email_for_verify')]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric|digits:6',
        ]);

        $tokenRecord = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (
            !$tokenRecord ||
            !Hash::check($request->otp, $tokenRecord->token) ||
            Carbon::parse($tokenRecord->created_at)->diffInMinutes(now()) > 10
        ) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau telah kedaluwarsa.']);
        }

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        session()->forget('email_for_verify');
        session([
            'email_for_password_reset' => $request->email,
            'otp_verified' => true
        ]);

        return redirect()->route('password.reset.form');
    }

    public function showResetForm()
    {
        if (!session('otp_verified') || !session('email_for_password_reset')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Silakan verifikasi OTP terlebih dahulu.']);
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($request->email != session('email_for_password_reset')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi tidak valid atau telah kedaluwarsa.']);
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        session()->forget(['email_for_password_reset', 'otp_verified']);

        return redirect()->route('login')->with('status', 'Password Anda telah berhasil diubah!');
    }
}