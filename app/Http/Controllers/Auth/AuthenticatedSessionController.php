<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Import class yang kita butuhkan
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman view untuk login.
     */
    public function create(): View
    {
        // 1. Ambil pengaturan global dari cache. Jika tidak ada, ambil dari DB lalu simpan ke cache.
        //    Ini terhubung dengan `Cache::forget('global_settings')` di SettingsController Anda.
        try {
            $globalSettings = Cache::rememberForever('global_settings', function () {
                $admin = User::find(1); // Mengambil pengaturan dari user admin (ID=1)
                return $admin ? $admin->settings : []; // Jika admin tidak ada, kembalikan array kosong
            });
        } catch (\Throwable $e) {
            $globalSettings = [];
        }

        // 2. Tentukan nama perusahaan dari pengaturan, berikan nilai default jika belum diatur.
        $companyName = $globalSettings['company_name'] ?? 'Nama Perusahaan Anda';

        // 3. Tentukan URL logo dari pengaturan, berikan logo default jika belum diatur.
        $logoUrl = isset($globalSettings['company_logo'])
            ? asset('storage/' . $globalSettings['company_logo'])
            : asset('images/default-logo.png'); // Siapkan logo default di public/images/

        // 4. Kirim variabel yang sudah dinamis ke view
        return view('auth.login', compact('companyName', 'logoUrl'));
    }

    /**
     * Menangani permintaan otentikasi yang masuk.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        try {
            $request->authenticate();
            $request->session()->regenerate();
            return redirect()->intended(RouteServiceProvider::HOME);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memproses login: ' . $e->getMessage());
        }
    }

    /**
     * Menghancurkan sesi (logout) pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}