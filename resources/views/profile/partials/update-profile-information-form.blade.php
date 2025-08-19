{{-- 1. Inisialisasi 'photoPreview' dengan URL foto saat ini atau default --}}
<section x-data="{ photoPreview: '{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : asset('images/default_avatar.png') }}' }">
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')
        
        <div class="flex items-center space-x-6">
            <div class="flex-shrink-0">
                {{-- 2. Gunakan satu elemen <img> untuk pratinjau yang dinamis --}}
                <span class="block h-20 w-20 rounded-full overflow-hidden">
                <img src="{{ asset('images/default_avatar.png') }}"class="w-full h-full object-cover" alt="Pratinjau Foto Profil">
                </span>
            </div>
            <div class="flex-grow">
                <label for="foto" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Foto Profil Baru</label>
                <input type="file" name="foto" id="foto" class="mt-1 block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700
                    hover:file:bg-indigo-100"
                    x-ref="foto"
                    x-on:change="
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            photoPreview = e.target.result;
                        };
                        reader.readAsDataURL($refs.foto.files[0]);
                    "
                >
                <p class="text-xs text-gray-500 mt-2">JPG, PNG, atau JPEG. Maks 2MB.</p>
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
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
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
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Tombol Simpan --}}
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