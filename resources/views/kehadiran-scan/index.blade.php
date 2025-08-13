<x-app-layout>
    {{-- Slot untuk judul header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Kehadiran Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-8 text-center">

                {{-- JAM DIGITAL LIVE --}}
                <div class="mb-6">
                    <p id="live-date" class="text-lg font-medium text-gray-500">Memuat tanggal...</p>
                    <p id="live-time" class="text-6xl font-bold text-gray-800 tracking-wider">00:00:00</p>
                </div>
                
                {{-- FORM SCAN --}}
                <form action="{{ route('kehadiran.scan.store') }}" method="POST">
                    @csrf

                    {{-- NOTIFIKASI SUKSES ATAU ERROR --}}
                    {{-- Notifikasi Sukses --}}
                    @if (session('success'))
                        <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-100" role="alert">
                            <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <span class="sr-only">Info</span>
                            <div class="ml-3 text-sm font-medium">
                                {{ session('success') }}
                            </div>
                            <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-green-100 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="document.getElementById('alert-success').style.display='none'" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                            </button>
                        </div>
                    @endif

                    {{-- Notifikasi Error --}}
                    @if (session('error'))
                        <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-100" role="alert">
                            <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <span class="sr-only">Info</span>
                            <div class="ml-3 text-sm font-medium">
                                {{ session('error') }}
                            </div>
                             <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-red-100 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" onclick="document.getElementById('alert-error').style.display='none'" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                            </button>
                        </div>
                    @endif


                    {{-- INPUT KARYAWAN ID --}}
                    <div class="mb-6">
                        <label for="karyawan_id" class="sr-only">ID Karyawan</label>
                        <input type="text" id="karyawan_id" name="karyawan_id" 
                               class="bg-gray-100 border-2 border-gray-300 text-gray-900 text-lg text-center rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-4" 
                               placeholder="SCAN ATAU KETIK ID KARYAWAN" 
                               required 
                               autofocus>
                    </div>

                    {{-- TOMBOL AKSI (MASUK & PULANG) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Tombol Masuk --}}
                        <button type="submit" name="action" value="masuk" 
                                class="w-full flex items-center justify-center text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-bold rounded-lg text-lg px-5 py-4 transition-colors duration-200">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            ABSEN MASUK
                        </button>
                        
                        {{-- Tombol Pulang --}}
                        <button type="submit" name="action" value="pulang" 
                                class="w-full flex items-center justify-center text-white bg-orange-500 hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-300 font-bold rounded-lg text-lg px-5 py-4 transition-colors duration-200">
                             <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            ABSEN PULANG
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- SCRIPT UNTUK JAM LIVE --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const timeEl = document.getElementById('live-time');
            const dateEl = document.getElementById('live-date');

            function padZero(num) {
                return num.toString().padStart(2, '0');
            }

            function updateLiveClock() {
                if (!timeEl || !dateEl) return;

                const now = new Date();
                
                // Format Waktu: HH:MM:SS
                timeEl.textContent = `${padZero(now.getHours())}:${padZero(now.getMinutes())}:${padZero(now.getSeconds())}`;
                
                // Format Tanggal Bahasa Indonesia
                const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateEl.textContent = now.toLocaleDateString('id-ID', dateOptions);
            }

            // Update setiap detik
            setInterval(updateLiveClock, 1000);
            
            // Panggil sekali saat load agar tidak ada jeda
            updateLiveClock();

            // Auto-hide notifikasi setelah 5 detik
            setTimeout(() => {
                const alertSuccess = document.getElementById('alert-success');
                const alertError = document.getElementById('alert-error');
                if(alertSuccess) alertSuccess.style.display = 'none';
                if(alertError) alertError.style.display = 'none';
            }, 5000);
        });
    </script>
    @endpush
</x-app-layout>