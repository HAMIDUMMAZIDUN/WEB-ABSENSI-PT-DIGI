<x-app-layout>
    {{-- Slot untuk judul halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pengaturan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Pesan Sukses setelah update --}}
            @if (session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            {{-- Card Utama --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    {{-- Form untuk menyimpan pengaturan --}}
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Bagian Tema --}}
                        <section>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Tema</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pilih gaya tampilan yang ingin Anda gunakan di seluruh aplikasi.</p>
                            
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                                {{-- Card Light Mode --}}
                                <div class="theme-card relative border-2 rounded-lg p-4 cursor-pointer {{ $settings['theme'] == 'light' ? 'border-indigo-600' : 'border-gray-300 dark:border-gray-700' }}" data-theme="light">
                                    <div class="absolute top-4 left-4">
                                        <input id="theme_light" name="theme" type="radio" value="light" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ $settings['theme'] == 'light' ? 'checked' : '' }}>
                                    </div>
                                    <div class="bg-gray-100 p-4 rounded-md">
                                        <div class="h-20 bg-white rounded-md flex flex-col justify-between p-2 shadow">
                                            <div class="flex justify-between gap-2">
                                                <div class="w-1/3 h-4 bg-gray-200 rounded"></div>
                                                <div class="w-2/3 h-4 bg-gray-200 rounded"></div>
                                            </div>
                                            <div class="w-full h-8 bg-gray-200 rounded"></div>
                                        </div>
                                    </div>
                                    <label for="theme_light" class="block text-center mt-4 text-lg font-medium text-gray-900 dark:text-gray-200">Light Mode</label>
                                </div>

                                {{-- Card Dark Mode --}}
                                <div class="theme-card relative border-2 rounded-lg p-4 cursor-pointer {{ $settings['theme'] == 'dark' ? 'border-indigo-600' : 'border-gray-300 dark:border-gray-700' }}" data-theme="dark">
                                    <div class="absolute top-4 left-4">
                                        <input id="theme_dark" name="theme" type="radio" value="dark" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ $settings['theme'] == 'dark' ? 'checked' : '' }}>
                                    </div>
                                    <div class="bg-gray-900 p-4 rounded-md">
                                        <div class="h-20 bg-gray-800 rounded-md flex flex-col justify-between p-2 shadow">
                                            <div class="flex justify-between gap-2">
                                                <div class="w-1/3 h-4 bg-gray-700 rounded"></div>
                                                <div class="w-2/3 h-4 bg-gray-700 rounded"></div>
                                            </div>
                                            <div class="w-full h-8 bg-gray-700 rounded"></div>
                                        </div>
                                    </div>
                                    <label for="theme_dark" class="block text-center mt-4 text-lg font-medium text-gray-900 dark:text-gray-200">Dark Mode</label>
                                </div>
                            </div>
                        </section>
                        
                        {{-- Divider --}}
                        <div class="my-8 border-t border-gray-200 dark:border-gray-700"></div>

                        {{-- Bagian Bahasa --}}
                        <section>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Bahasa</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pilih bahasa yang diinginkan untuk antarmuka.</p>
                            <select id="language" name="language" class="mt-4 block w-40 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="id" {{ $settings['language'] == 'id' ? 'selected' : '' }}>IND</option>
                                <option value="en" {{ $settings['language'] == 'en' ? 'selected' : '' }}>ENG</option>
                            </select>
                        </section>

                        {{-- Tombol Simpan --}}
                        <div class="mt-10 flex justify-end">
                            <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Script untuk interaktivitas pilihan tema --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeCards = document.querySelectorAll('.theme-card');

            // Fungsi untuk menerapkan tema secara visual
            function applyTheme(theme) {
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                // Simpan pilihan ke localStorage agar persisten antar halaman
                localStorage.setItem('theme', theme);
            }

            themeCards.forEach(card => {
                card.addEventListener('click', function () {
                    const selectedTheme = this.dataset.theme;
                    
                    // Hapus style aktif dari semua card
                    themeCards.forEach(c => {
                        c.classList.remove('border-indigo-600');
                        c.classList.add('border-gray-300', 'dark:border-gray-700');
                    });
                    
                    // Tambahkan style aktif ke card yang diklik
                    this.classList.remove('border-gray-300', 'dark:border-gray-700');
                    this.classList.add('border-indigo-600');
                    
                    // Tandai radio button yang sesuai
                    this.querySelector('input[type="radio"]').checked = true;

                    // Terapkan tema ke seluruh halaman secara real-time
                    applyTheme(selectedTheme);
                });
            });
        });
    </script>
    @endpush

</x-app-layout>