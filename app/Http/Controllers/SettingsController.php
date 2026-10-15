<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Pengaturan hanya dapat diakses oleh Administrator.');
        }

        $userSettings = $user->settings ?? [];
        $admin = User::find(1);
        $globalSettings = ($admin && $admin->settings) ? $admin->settings : [];
        $settings = array_merge($globalSettings, $userSettings);
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Pengaturan hanya dapat diubah oleh Administrator.');
        }

        $validatedData = $request->validate([
            'theme' => ['required', Rule::in(['light', 'dark'])],
            'company_name' => ['required', 'string', 'max:50000'],
            'company_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:50000'],
            'login_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:50000'],
        ]);

        $admin = User::find(1);
        if (!$admin) {
            return back()->withErrors('Admin user with ID 1 not found.');
        }

        $currentSettings = $admin->settings ?? [];

        if ($request->hasFile('company_logo')) {
            if (isset($currentSettings['company_logo'])) {
                Storage::disk('public')->delete($currentSettings['company_logo']);
            }
            $validatedData['company_logo'] = $request->file('company_logo')->store('settings', 'public');
        }

        if ($request->hasFile('login_background')) {
            if (isset($currentSettings['login_background'])) {
                Storage::disk('public')->delete($currentSettings['login_background']);
            }
            $validatedData['login_background'] = $request->file('login_background')->store('settings', 'public');
        }

        $loggedInUser = Auth::user();
        $loggedInUser->settings = array_merge((array)($loggedInUser->settings ?? []), ['theme' => $validatedData['theme']]);
        $loggedInUser->save();

        $admin->settings = array_merge((array)$currentSettings, (array)$validatedData);
        $admin->save();

        Cache::forget('global_settings');

        return redirect()->route('settings.show')->with('status', 'Pengaturan berhasil diperbarui!');
    }
}