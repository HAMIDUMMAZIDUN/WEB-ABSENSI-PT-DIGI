<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // <-- 1. PASTIKAN STR FACADE DI-IMPORT
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // --- LOGIKA BARU UNTUK PROSES UPLOAD FOTO ---
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            // 2. Siapkan nama file baru berdasarkan nama karyawan
            $file = $request->file('foto');
            $namaKaryawan = $user->name; // Mengambil nama dari user
            
            // Mengubah nama menjadi format aman (contoh: "Ujang Sutejo" -> "ujang-sutejo")
            $namaFileAman = Str::slug($namaKaryawan); 
            
            // Mengambil ekstensi asli file (contoh: .jpg, .png)
            $ekstensi = $file->getClientOriginalExtension();

            // Menggabungkan semuanya menjadi nama file unik untuk mencegah duplikat
            $namaFileFinal = $namaFileAman . '_' . time() . '.' . $ekstensi;

            // Pindahkan file langsung ke public/images
            $file->move(public_path('images'), $namaFileFinal);
            $user->foto = $namaFileFinal; 

        }
        // --- AKHIR LOGIKA UPLOAD FOTO ---

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();

        // Hapus juga foto profil dari storage saat akun dihapus
        // 4. Perbaikan kecil: Menggunakan 'foto' agar konsisten
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}