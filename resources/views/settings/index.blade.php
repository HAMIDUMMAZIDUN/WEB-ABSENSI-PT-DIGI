<x-app-layout>
    <x-slot name="title">
        Setting Aplikasi
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold">Oops! Terjadi Kesalahan.</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <section>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Tampilan Publik</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Atur logo, nama, dan gambar latar untuk halaman login.</p>
                            
                            <div class="mt-6 space-y-6">
                                <div>
                                    <label for="company_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Perusahaan</label>
                                    <input type="text" name="company_name" id="company_name" class="mt-1 block w-full bg-white dark:bg-white text-gray-900 dark:text-gray-900 border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('company_name', $settings['company_name'] ?? '') }}" required>
                                    @error('company_name')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="company_logo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Logo Perusahaan</label>
                                    @if(!empty($settings['company_logo']))
                                    <img src="{{ asset('storage/' . $settings['company_logo']) }}" alt="Logo saat ini" class="mt-2 h-20 w-20 rounded-full object-cover">
                                    @endif
                                    <input type="file" name="company_logo" id="company_logo" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    <p class="text-xs text-gray-500 mt-1">Gunakan file PNG/JPG (maks 2MB). Biarkan kosong jika tidak ingin mengubah.</p>
                                    @error('company_logo')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="login_background" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Latar Login</label>
                                    @if(!empty($settings['login_background']))
                                    <img src="{{ asset('storage/' . $settings['login_background']) }}" alt="Latar saat ini" class="mt-2 h-24 w-auto rounded-lg object-cover">
                                    @endif
                                    <input type="file" name="login_background" id="login_background" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    <p class="text-xs text-gray-500 mt-1">Gunakan file PNG/JPG (maks 4MB). Biarkan kosong jika tidak ingin mengubah.</p>
                                    @error('login_background')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <div class="my-8 border-t border-gray-200 dark:border-gray-700"></div>

                        <section>
                             <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Tema</h3>
                             <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pilih gaya tampilan yang ingin Anda gunakan di seluruh aplikasi.</p>
                            
                             <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                                  <div class="theme-card relative border-2 rounded-lg p-4 cursor-pointer {{ ($settings['theme'] ?? 'light') == 'light' ? 'border-indigo-600' : 'border-gray-300 dark:border-gray-700' }}" data-theme="light">
                                       <div class="absolute top-4 left-4">
                                            <input id="theme_light" name="theme" type="radio" value="light" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ ($settings['theme'] ?? 'light') == 'light' ? 'checked' : '' }}>
                                       </div>
                                       <div class="bg-gray-100 p-4 rounded-md">
                                            <div class="h-20 bg-white rounded-md flex flex-col justify-between p-2 shadow">
                                                 <div class="flex justify-between gap-2"><div class="w-1/3 h-4 bg-gray-200 rounded"></div><div class="w-2/3 h-4 bg-gray-200 rounded"></div></div>
                                                 <div class="w-full h-8 bg-gray-200 rounded"></div>
                                            </div>
                                       </div>
                                       <label for="theme_light" class="block text-center mt-4 text-lg font-medium text-gray-900 dark:text-gray-200">Light Mode</label>
                                  </div>

                                  <div class="theme-card relative border-2 rounded-lg p-4 cursor-pointer {{ ($settings['theme'] ?? 'light') == 'dark' ? 'border-indigo-600' : 'border-gray-300 dark:border-gray-700' }}" data-theme="dark">
                                       <div class="absolute top-4 left-4">
                                            <input id="theme_dark" name="theme" type="radio" value="dark" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ ($settings['theme'] ?? 'light') == 'dark' ? 'checked' : '' }}>
                                       </div>
                                       <div class="bg-gray-900 p-4 rounded-md">
                                            <div class="h-20 bg-gray-800 rounded-md flex flex-col justify-between p-2 shadow">
                                                 <div class="flex justify-between gap-2"><div class="w-1/3 h-4 bg-gray-700 rounded"></div><div class="w-2/3 h-4 bg-gray-700 rounded"></div></div>
                                                 <div class="w-full h-8 bg-gray-700 rounded"></div>
                                            </div>
                                       </div>
                                       <label for="theme_dark" class="block text-center mt-4 text-lg font-medium text-gray-900 dark:text-gray-200">Dark Mode</label>
                                  </div>
                             </div>
                        </section>

                        <div class="my-8 border-t border-gray-200 dark:border-gray-700"></div>

                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeCards = document.querySelectorAll('.theme-card');
            themeCards.forEach(card => {
                card.addEventListener('click', function () {
                    const selectedTheme = this.dataset.theme;
                    // Hapus border dari semua card dan tambahkan ke yang diklik
                    themeCards.forEach(c => {
                        c.classList.remove('border-indigo-600');
                        c.classList.add('border-gray-300', 'dark:border-gray-700');
                    });
                    this.classList.remove('border-gray-300', 'dark:border-gray-700');
                    this.classList.add('border-indigo-600');
                    
                    // Cek radio button yang sesuai
                    this.querySelector('input[type="radio"]').checked = true;

                    // Script untuk live preview (opsional, tidak mempengaruhi penyimpanan)
                    if (selectedTheme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                    // Simpan preferensi tema di localStorage untuk konsistensi UI
                    localStorage.setItem('theme', selectedTheme);
                });
            });
        });
    </script>
    @endpush
</x-app-layout>