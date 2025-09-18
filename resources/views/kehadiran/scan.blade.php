<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Kehadiran Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-8 text-center">

                <div class="mb-6">
                    <p id="live-date" class="text-lg font-medium text-gray-500">Memuat tanggal...</p>
                    <p id="live-time" class="text-6xl font-bold text-gray-800 tracking-wider">00:00:00</p>
                </div>
                
                <!-- [BARU] Tampilan status absensi saat ini -->
                <div id="status-display" class="mb-6 p-4 rounded-lg transition-all duration-300 bg-emerald-100">
                    <p class="text-xl font-medium text-gray-700">Mode Absensi Saat Ini:</p>
                    <p id="status-text" class="text-3xl font-bold text-emerald-600">MASUK</p>
                </div>

                <!-- Form sekarang tidak memiliki tombol submit manual -->
                <form id="scan-form" action="{{ route('kehadiran.scan.store') }}" method="POST">
                    @csrf
                    @if (session('success'))
                        <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-100" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-100" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-6">
                        <label for="karyawan_id" class="sr-only">ID Karyawan</label>
                        <input type="text" id="karyawan_id" name="karyawan_id" 
                               class="bg-gray-100 border-2 border-gray-300 text-gray-900 text-lg text-center rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-4 transition-all" 
                               placeholder="TEMPELKAN KARTU PADA SCANNER" 
                               required 
                               autofocus>
                    </div>

                    <!-- [BARU] Input tersembunyi untuk menyimpan nilai 'action' dari Arduino -->
                    <input type="hidden" id="action-input" name="action" value="masuk">

                </form>
            </div>
        </div>
    </div>

</x-app-layout>
