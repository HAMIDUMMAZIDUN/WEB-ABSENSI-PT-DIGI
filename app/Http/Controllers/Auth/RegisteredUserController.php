<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View|RedirectResponse
    {
        if (!env('ALLOW_REGISTRATION', true)) {
            return redirect()->route('login')->with('error', 'Pendaftaran akun publik saat ini dinonaktifkan demi keamanan.');
        }

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (!env('ALLOW_REGISTRATION', true)) {
            return redirect()->route('login')->with('error', 'Pendaftaran akun publik saat ini dinonaktifkan demi keamanan.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $baseUsername = \Illuminate\Support\Str::slug($request->name, '');
        $username = $baseUsername . '_' . rand(1000, 9999);

        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'email' => $request->email,
            'role' => 'karyawan', // Akun publik baru selalu berstatus karyawan
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
