<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     * Method ini mengambil data pengaturan dari user yang sedang login
     * dan menampilkannya di view 'settings.show'.
     */
    public function show()
    {
        $user = Auth::user();

        // Ambil pengaturan yang sudah ada dari database.
        // Jika belum ada, gunakan nilai default.
        // Ini membutuhkan $casts di Model User (lihat di bawah).
        $settings = $user->settings ?? [
            'theme' => 'light',
            'language' => 'id',
            'notification_volume' => 80, // Contoh data tambahan
        ];

        // Kirim data settings ke view
        return view('settings.index', compact('settings'));
    }

    /**
     * Memperbarui pengaturan pengguna.
     * Method ini akan memvalidasi data yang dikirim dari form,
     * lalu menyimpannya ke database.
     */
    public function update(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'theme' => ['required', Rule::in(['light', 'dark'])],
            'language' => ['required', Rule::in(['id', 'en'])],
            // 'notification_volume' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        // Ambil user yang sedang login
        $user = Auth::user();

        // Simpan data yang sudah divalidasi ke kolom 'settings'
        $user->settings = $validated;
        $user->save();

        // Redirect kembali ke halaman pengaturan dengan pesan sukses
        return redirect()->route('settings.index')->with('status', 'Pengaturan berhasil diperbarui!');
    }
}