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
                
                <div id="status-display" class="mb-6 p-4 rounded-lg transition-all duration-300 bg-emerald-100">
                    <p class="text-xl font-medium text-gray-700">Mode Absensi Saat Ini:</p>
                    <p id="status-text" class="text-3xl font-bold text-emerald-600">MASUK</p>
                </div>

                <!-- [BARU] Container untuk menampilkan notifikasi dinamis -->
                <div id="dynamic-alert-container" class="h-16"></div>

                <form id="scan-form" action="#" method="POST" onsubmit="return false;">
                    @csrf
                    {{-- Pesan session tidak lagi digunakan untuk notifikasi real-time --}}
                    
                    <div class="mb-6">
                        <label for="karyawan_id" class="sr-only">ID Karyawan</label>
                        <input type="text" id="karyawan_id" name="karyawan_id" 
                               class="bg-gray-100 border-2 border-gray-300 text-gray-900 text-lg text-center rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-4 transition-all duration-300" 
                               placeholder="TEMPELKAN KARTU PADA SCANNER" 
                               required 
                               autofocus>
                    </div>

                    <input type="hidden" id="action-input" name="action" value="masuk">

                </form>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateElement = document.getElementById('live-date');
            const timeElement = document.getElementById('live-time');
            const alertContainer = document.getElementById('dynamic-alert-container');
            const statusDisplay = document.getElementById('status-display');
            const statusText = document.getElementById('status-text');
            const cardIdInput = document.getElementById('karyawan_id');

            // Map untuk styling status
            const statusStyles = {
                MASUK: { bg: 'bg-emerald-100', text: 'text-emerald-600' },
                ISTIRAHAT: { bg: 'bg-blue-100', text: 'text-blue-600' },
                KEMBALI: { bg: 'bg-indigo-100', text: 'text-indigo-600' },
                PULANG: { bg: 'bg-rose-100', text: 'text-rose-600' }
            };

            // Fungsi untuk update jam live
            function updateClock() {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateElement.textContent = now.toLocaleDateString('id-ID', options);
                timeElement.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
            }
            updateClock();
            setInterval(updateClock, 1000);

            // Fungsi untuk mengambil status scan terakhir dari server
            async function fetchLatestScan() {
                try {
                    // [PENTING] URL ini perlu Anda buat di routes/api.php
                    const response = await fetch("{{ route('api.latest.scans') }}");
                    if (!response.ok) return;

                    const result = await response.json();

                    // Hapus notifikasi yang ada sebelumnya
                    alertContainer.innerHTML = '';

                    if (result && result.data) {
                        const scan = result.data;
                        
                        // Buat elemen notifikasi baru
                        const alertDiv = document.createElement('div');
                        const isSuccess = result.status === 'success';
                        
                        alertDiv.className = `flex items-center p-4 mb-4 rounded-lg ${isSuccess ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
                        alertDiv.setAttribute('role', 'alert');
                        alertDiv.textContent = scan.message;
                        alertContainer.appendChild(alertDiv);
                        
                        // Update tampilan status utama
                        statusText.textContent = scan.action.toUpperCase();
                        cardIdInput.value = scan.nama; // Tampilkan nama karyawan setelah scan
                        
                        // Update warna status display
                        const newStyle = statusStyles[scan.action.toUpperCase()] || statusStyles.MASUK;
                        statusDisplay.className = `mb-6 p-4 rounded-lg transition-all duration-300 ${newStyle.bg}`;
                        statusText.className = `text-3xl font-bold transition-all duration-300 ${newStyle.text}`;

                        // Hilangkan notifikasi dan reset input setelah 5 detik
                        setTimeout(() => {
                            alertDiv.style.transition = 'opacity 0.5s ease';
                            alertDiv.style.opacity = '0';
                            setTimeout(() => {
                                alertDiv.remove();
                                cardIdInput.value = '';
                                cardIdInput.placeholder = 'TEMPELKAN KARTU PADA SCANNER';
                            }, 500);
                        }, 5000);
                    }
                } catch (error) {
                    console.error('Gagal mengambil status scan:', error);
                }
            }

            // Panggil fungsi fetch setiap 3 detik
            setInterval(fetchLatestScan, 3000);
        });
    </script>
    @endpush
</x-app-layout>

