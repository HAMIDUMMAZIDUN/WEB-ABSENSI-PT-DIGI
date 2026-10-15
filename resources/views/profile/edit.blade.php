<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if ($user->isProtectedAccount())
                <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-200 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 text-amber-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <div>
                        <strong class="font-semibold">Akun Administrator Utama Dilindungi</strong>
                        <p class="mt-0.5 text-xs text-amber-700 dark:text-amber-300">Untuk keamanan deployment di Vercel / hosting publik, alamat email, akses admin, dan akun ini dilindungi dari pengubahan atau penghapusan oleh orang lain.</p>
                    </div>
                </div>
            @endif

            {{-- Form untuk Informasi Profil --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Informasi Profil
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Perbarui informasi profil dan alamat email akun Anda.
                        </p>
                    </header>
                    
                    <section x-data="{ photoPreview: '{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('images/default_avatar.png') }}' }" class="mt-6">
                        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                            @csrf
                        </form>

                        <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            
                            {{-- Input Foto Profil --}}
                            <div class="flex items-center space-x-6">
                                <div class="flex-shrink-0">
                                    <span class="block h-20 w-20 rounded-full overflow-hidden">
                                        <img :src="photoPreview" alt="Pratinjau Foto Profil" class="w-full h-full object-cover">
                                    </span>
                                </div>
                                <div class="flex-grow">
                                    <label for="foto" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Foto Profil Baru</label>
                                    <input type="file" name="foto" id="foto" class="mt-1 block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300
                                        hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800"
                                        x-ref="foto"
                                        x-on:change="
                                            const reader = new FileReader();
                                            reader.onload = (e) => {
                                                photoPreview = e.target.result;
                                            };
                                            reader.readAsDataURL($refs.foto.files[0]);
                                        "
                                    >
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">JPG, PNG, atau JPEG. Maks 2MB.</p>
                                    <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                                </div>
                            </div>
                            
                            {{-- Input Nama --}}
                            <div>
                                <x-input-label for="name" value="Nama" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            {{-- Input Email --}}
                            <div>
                                <x-input-label for="email" value="Email" />
                                @if($user->isProtectedAccount())
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full opacity-70 cursor-not-allowed bg-gray-100 dark:bg-gray-700" :value="old('email', $user->email)" required readonly />
                                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">Email Administrator utama dilindungi dan tidak dapat diubah.</p>
                                @else
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                                @endif
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <div>
                                        <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                                            Alamat email Anda belum diverifikasi.
                                            <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                Klik di sini untuk mengirim ulang email verifikasi.
                                            </button>
                                        </p>
                                        @if (session('status') === 'verification-link-sent')
                                            <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                                Tautan verifikasi baru telah dikirim ke alamat email Anda.
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>Simpan</x-primary-button>
                                @if (session('status') === 'profile-updated')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">
                                        Tersimpan.
                                    </p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>

            {{-- Form untuk Update Kata Sandi --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                     <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Perbarui Kata Sandi
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.
                        </p>
                    </header>

                    @if ($user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true))
                        <div class="mt-4 p-3 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-xs text-amber-700 dark:text-amber-300 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Perubahan kata sandi akun Administrator dikunci pada mode hosting demi keamanan.</span>
                        </div>
                    @endif

                    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <x-input-label for="update_password_current_password" value="Kata Sandi Saat Ini" />
                            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" :disabled="$user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true)" />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="update_password_password" value="Kata Sandi Baru" />
                            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" :disabled="$user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true)" />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="update_password_password_confirmation" value="Konfirmasi Kata Sandi" />
                            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" :disabled="$user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true)" />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            @if(!($user->isProtectedAccount() && env('PROTECT_ADMIN_ACCOUNT', true)))
                                <x-primary-button>Simpan</x-primary-button>
                            @else
                                <button type="button" disabled class="px-4 py-2 bg-gray-400 text-white rounded-md text-xs uppercase font-semibold cursor-not-allowed opacity-60">Terkunci</button>
                            @endif
                            @if (session('status') === 'password-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">
                                    Tersimpan.
                                </p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
