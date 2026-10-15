<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Menampilkan form edit profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil pengguna, termasuk foto.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Perlindungan: cegah pengubahan email akun Administrator utama
        if ($user->isProtectedAccount() && $request->input('email') !== $user->email) {
            return Redirect::route('profile.edit')->with('error', 'Alamat email akun Administrator dilindungi demi keamanan dan tidak dapat diubah.');
        }

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // --- LOGIKA UPLOAD FOTO YANG DIPERBAIKI ---
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru di direktori 'fotos_profil' di dalam storage/app/public
            // Path yang dikembalikan akan relatif, misalnya: 'fotos_profil/namafile.jpg'
            $path = $request->file('foto')->store('fotos_profil', 'public');
            
            // Simpan path ini ke database
            $user->foto = $path;
        }
        // --- AKHIR LOGIKA UPLOAD FOTO ---

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi pengguna.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Perlindungan: cegah pengubahan password admin jika proteksi aktif
        if ($user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true)) {
            return back()->with('error', 'Kata sandi akun Administrator dilindungi dan tidak dapat diubah demi keamanan hosting.');
        }

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Perlindungan: akun Admin utama tidak boleh dihapus
        if ($user->isProtectedAccount()) {
            return Redirect::route('profile.edit')->with('error', 'Akun Administrator utama dilindungi dan tidak dapat dihapus.');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        Auth::logout();

        // Hapus foto profil dari storage saat akun dihapus
        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('success', 'Akun berhasil dihapus.');
    }
}

