<x-guest-layout>
    <div class="w-full max-w-md p-8 space-y-8 bg-white shadow-lg rounded-xl">
        <div class="text-center">
            <img src="{{ $logoUrl }}" alt="Logo PT" class="w-24 h-24 mx-auto mb-4 rounded-full object-cover ring-4 ring-indigo-500/10 ring-offset-2" onerror="this.onerror=null;this.src='https://placehold.co/96x96/e0e0e0/333?text=Logo';">

            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Absensi Karyawan
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                {{ $companyName }}
            </p>
        </div>

        @if (session('status'))
            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pengumuman / Info Akun Login Administrator --}}
        <div class="rounded-xl border border-indigo-100 bg-indigo-50/80 p-4 shadow-xs">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5 p-1.5 bg-indigo-600 text-white rounded-lg shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-900">
                            Akses Login Administrator
                        </h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-200 text-indigo-800">
                            Demo / Admin
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-indigo-700">
                        Gunakan kredensial berikut untuk masuk dengan hak akses Admin:
                    </p>
                    <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                        <div class="p-2 bg-white rounded-lg border border-indigo-100">
                            <span class="text-gray-400 block text-[10px] uppercase font-medium">Username</span>
                            <span class="font-mono font-semibold text-gray-800">admin</span>
                        </div>
                        <div class="p-2 bg-white rounded-lg border border-indigo-100">
                            <span class="text-gray-400 block text-[10px] uppercase font-medium">Password</span>
                            <span class="font-mono font-semibold text-gray-800">password</span>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <button type="button" 
                                onclick="fillAdminCredentials()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 active:scale-95 transition-all shadow-xs cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Isi Otomatis</span>
                        </button>
                        <span class="text-[11px] text-indigo-600">Klik untuk langsung mengisi form</span>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.095a1.23 1.23 0 00.41-1.412A6.998 6.998 0 0010 11.5a6.998 6.998 0 00-6.535 2.993z" />
                    </svg>
                </div>
                <x-text-input
                    id="username"
                    class="block w-full pl-10"
                    type="text"
                    name="username"
                    :value="old('username')"
                    required
                    autofocus
                    placeholder="Username"
                    autocomplete="username" />
                <x-input-error :messages="$errors->get('username')" class="mt-2" />
            </div>

            <div class="relative" x-data="{ show: false }">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                    </svg>
                </div>
                <x-text-input
                    id="password"
                    class="block w-full pl-10 pr-10"
                    ::type="show ? 'text' : 'password'"
                    name="password"
                    required
                    placeholder="Password"
                    autocomplete="current-password" />
                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600">
                        <svg x-show="!show" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.022 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                        </svg>
                        <svg x-show="show" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L6.228 6.228" />
                        </svg>
                    </button>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900">Ingat Saya</label>
                </div>
                <div class="text-sm">
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">
                        Lupa Password?
                    </a>
                    @endif
                </div>
            </div>

            <div>
                <x-primary-button class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 ease-in-out transform hover:scale-[1.02]">
                    Login
                </x-primary-button>
            </div>
        </form>
    </div>

    <script>
        function fillAdminCredentials() {
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            if (usernameInput && passwordInput) {
                usernameInput.value = 'admin';
                passwordInput.value = 'password';
                usernameInput.dispatchEvent(new Event('input', { bubbles: true }));
                passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
                passwordInput.focus();
            }
        }
    </script>
</x-guest-layout>