<x-app-layout>
    <x-slot name="title">
        Dashboard
    </x-slot>

    {{-- Variabel warna departemen --}}
    @php
    $deptColors = [
        'Engineering' => 'bg-red-200 text-red-800',
        'Marketing' => 'bg-green-200 text-green-800',
        'Finance' => 'bg-purple-200 text-purple-800',
        'Product' => 'bg-indigo-200 text-indigo-800',
        'IT Support' => 'bg-yellow-200 text-yellow-800',
        'Sales' => 'bg-pink-200 text-pink-800',
        'Operations' => 'bg-blue-200 text-blue-800',
        'HRD' => 'bg-teal-200 text-teal-800',
    ];
    @endphp

    <div class="space-y-8">
        {{-- Bagian Atas: Ilustrasi & Status Absensi --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-green-500/20 rounded-2xl p-6 flex items-center justify-center min-h-[260px]">
                <div class="text-center">
                    <img src="{{ asset('images/animedashboard.png') }}" alt="Ilustrasi Absensi" class="max-w-xs mx-auto -mb-4">
                </div>
            </div>
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg shadow-gray-200/50 dark:shadow-none">
                    <p id="date-display" class="font-semibold text-gray-500 dark:text-gray-400 tracking-wide text-center">Memuat tanggal...</p>
                    <p id="time-display" class="text-5xl font-bold text-gray-800 dark:text-gray-100 my-2 text-center">00:00:00</p>
                </div>
                {{-- Slider Absensi --}}
                <div id="absensi-slider" class="splide bg-gradient-to-br from-emerald-500 to-green-600 text-white rounded-2xl shadow-lg shadow-emerald-500/40 overflow-hidden relative">
                    <div class="splide__track">
                        <ul class="splide__list">
                            @php $karyawanYangSudahAbsen = $karyawanWithAbsensi->filter(fn($k) => $k->absensiHariIni); @endphp
                            @forelse($karyawanYangSudahAbsen as $karyawan)
                            <li class="splide__slide"
                                data-jam-masuk="{{ $karyawan->absensiHariIni->jam_masuk }}"
                                data-jam-pulang="{{ $karyawan->absensiHariIni->jam_pulang }}">
                                <div class="p-6">
                                    <h3 class="font-bold text-xl mb-3">Absensi Karyawan</h3>
                                    <div class="space-y-1 min-h-[90px]">
                                        <p class="font-semibold text-lg truncate" title="{{ $karyawan->nama_karyawan }}">{{ $karyawan->nama_karyawan }}</p>
                                        
                                        <div class="text-sm text-white/90 grid grid-cols-2 gap-x-4">
                                            <p>Masuk: <strong>{{ \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_masuk)->format('H:i') }}</strong></p>
                                            <p>Pulang: <strong>{{ $karyawan->absensiHariIni->jam_pulang ? \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_pulang)->format('H:i') : '-' }}</strong></p>
                                            <p>Istirahat: <strong>{{ $karyawan->absensiHariIni->jam_istirahat ? \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_istirahat)->format('H:i') : '-' }}</strong></p>
                                            <p>Kembali: <strong>{{ $karyawan->absensiHariIni->jam_kembali ? \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_kembali)->format('H:i') : '-' }}</strong></p>
                                        </div>

                                    </div>
                                    <div class="mt-5">
                                        <span class="text-xs font-medium text-white/80">Sisa waktu kerja hari ini</span>
                                        <div class="durasi-timer font-mono text-2xl font-bold tracking-wider my-1">00:00:00</div>
                                        <div class="w-full bg-white/30 rounded-full h-2">
                                            <div class="bg-white h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @empty
                            <li class="splide__slide">
                                <div class="p-6 text-center flex items-center justify-center min-h-[218px]">
                                    <div>
                                        <p class="font-semibold text-lg">Belum ada absensi hari ini.</p>
                                        <p class="text-sm text-white/90 mt-1">Data akan muncul setelah ada scan masuk.</p>
                                    </div>
                                </div>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian Bawah: Tabel Karyawan --}}
        <div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">Daftar Kehadiran Karyawan Hari Ini</h3>
             {{-- [RESPONSIVE] Menambahkan flex-wrap untuk layar kecil --}}
             <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-4 mb-6">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" /></svg>
                    </div>
                    <input type="text" name="search" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm shadow-sm" placeholder="Cari nama karyawan..." value="{{ request('search') }}">
                </div>
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 px-6 rounded-lg transition-colors shadow-sm w-full sm:w-auto">Cari</button>
            </form>
            <div id="tabel-karyawan-slider" class="splide relative">
                <div class="splide__track">
                    <ul class="splide__list">
                        @forelse ($karyawanWithAbsensi->chunk(10) as $chunk)
                        <li class="splide__slide">
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-4 sm:p-6 overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th scope="col" class="py-3 px-4 sm:px-6 w-12 text-center">No</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6">Nama Karyawan</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6 text-center">Masuk</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6 text-center">Istirahat</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6 text-center">Kembali</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6 text-center">Pulang</th>
                                            <th scope="col" class="py-3 px-4 sm:px-6 text-center">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($chunk as $item)
                                        <tr class="@if($loop->odd) bg-white dark:bg-gray-800 @else bg-emerald-50 dark:bg-gray-800/50 @endif border-b dark:border-gray-700 hover:bg-emerald-100 dark:hover:bg-gray-700 transition-colors duration-200">
                                            <td class="py-4 px-4 sm:px-6 font-medium text-gray-900 dark:text-gray-100 text-center">{{ ($loop->parent->index * 10) + $loop->iteration }}</td>
                                            <td class="py-4 px-4 sm:px-6">
                                                <div class="flex items-center space-x-3">
                                                    @if($item->foto && $item->foto !== 'photos/karyawan/default.png')
                                                    <img src="{{ asset($item->foto) }}" alt="Foto {{ $item->nama_karyawan }}" class="w-10 h-10 rounded-full object-cover">
                                                    @else
                                                    <div class="w-10 h-10 rounded-full bg-emerald-200 flex items-center justify-center flex-shrink-0">
                                                        <span class="font-bold text-lg text-emerald-700">{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}</span>
                                                    </div>
                                                    @endif
                                                    <div>
                                                        <div class="font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $item->nama_karyawan }}</div>
                                                        <div class="text-xs truncate">{{ $item->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 sm:px-6 text-center font-mono text-gray-800 dark:text-gray-200">{{ $item->absensiHariIni ? \Carbon\Carbon::parse($item->absensiHariIni->jam_masuk)->format('H:i:s') : '--:--' }}</td>
                                            <td class="py-4 px-4 sm:px-6 text-center font-mono text-gray-800 dark:text-gray-200">{{ $item->absensiHariIni && $item->absensiHariIni->jam_istirahat ? \Carbon\Carbon::parse($item->absensiHariIni->jam_istirahat)->format('H:i:s') : '--:--' }}</td>
                                            <td class="py-4 px-4 sm:px-6 text-center font-mono text-gray-800 dark:text-gray-200">{{ $item->absensiHariIni && $item->absensiHariIni->jam_kembali ? \Carbon\Carbon::parse($item->absensiHariIni->jam_kembali)->format('H:i:s') : '--:--' }}</td>
                                            <td class="py-4 px-4 sm:px-6 text-center font-mono text-gray-800 dark:text-gray-200">{{ $item->absensiHariIni && $item->absensiHariIni->jam_pulang ? \Carbon\Carbon::parse($item->absensiHariIni->jam_pulang)->format('H:i:s') : '--:--' }}</td>
                                            <td class="py-4 px-4 sm:px-6 text-center">
                                                <button class="detail-button bg-green-100 text-green-700 text-xs font-bold py-2 px-4 rounded-lg hover:bg-green-200 dark:bg-green-700/20 dark:text-green-300 dark:hover:bg-green-700/40"
                                                    data-nama="{{ $item->nama_karyawan }}"
                                                    data-email="{{ $item->email }}"
                                                    data-foto="{{ ($item->foto && $item->foto !== 'photos/karyawan/default.png') ? asset($item->foto) : '' }}"
                                                    data-initial="{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}"
                                                    data-nik="{{ $item->nik }}"
                                                    data-jabatan="{{ $item->bagian }}"
                                                    data-status="{{ $item->status }}"
                                                    data-bergabung="{{ \Carbon\Carbon::parse($item->tanggal_bergabung)->isoFormat('D MMMM YYYY') }}"
                                                    data-kontak="{{ $item->kontak }}"
                                                    data-alamat="{{ $item->alamat }}"
                                                    data-jam-masuk="{{ $item->absensiHariIni ? \Carbon\Carbon::parse($item->absensiHariIni->jam_masuk)->format('H:i:s') : 'N/A' }}"
                                                    data-jam-istirahat="{{ $item->absensiHariIni && $item->absensiHariIni->jam_istirahat ? \Carbon\Carbon::parse($item->absensiHariIni->jam_istirahat)->format('H:i:s') : 'N/A' }}"
                                                    data-jam-kembali="{{ $item->absensiHariIni && $item->absensiHariIni->jam_kembali ? \Carbon\Carbon::parse($item->absensiHariIni->jam_kembali)->format('H:i:s') : 'N/A' }}"
                                                    data-jam-pulang="{{ $item->absensiHariIni && $item->absensiHariIni->jam_pulang ? \Carbon\Carbon::parse($item->absensiHariIni->jam_pulang)->format('H:i:s') : 'N/A' }}">
                                                    View
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </li>
                        @empty
                        <li class="splide__slide">
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-semibold">Tidak ada karyawan yang ditemukan.</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                            </div>
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail --}}
    <div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all duration-300 scale-95 opacity-0" id="modal-content">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Detail Karyawan & Absensi</h3>
                <button id="close-modal-button" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1 flex flex-col items-center text-center">
                        <img id="modal-foto" src="" alt="Foto Karyawan" class="w-32 h-32 rounded-full object-cover border-4 border-emerald-200 shadow-md">
                        <div id="modal-initial-avatar" class="hidden w-32 h-32 rounded-full bg-emerald-200 flex items-center justify-center border-4 border-emerald-200 shadow-md">
                            <span id="modal-initial" class="font-bold text-5xl text-emerald-700"></span>
                        </div>
                        <h4 id="modal-nama" class="mt-4 text-xl font-bold text-gray-900 dark:text-gray-100">Nama Karyawan</h4>
                        <p id="modal-email" class="text-sm text-gray-500 dark:text-gray-400">email@karyawan.com</p>
                    </div>
                    <div class="md:col-span-2 grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        {{-- Data Karyawan --}}
                        <div><p class="text-gray-500 dark:text-gray-400 font-semibold">NIK</p><p id="modal-nik" class="text-gray-800 dark:text-gray-200 font-medium"></p></div>
                        <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Bagian</p><p id="modal-jabatan" class="text-gray-800 dark:text-gray-200 font-medium"></p></div>
                        <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Status</p><p id="modal-status" class="text-gray-800 dark:text-gray-200 font-medium capitalize"></p></div>
                        <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Tanggal Bergabung</p><p id="modal-bergabung" class="text-gray-800 dark:text-gray-200 font-medium"></p></div>
                        <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Kontak</p><p id="modal-kontak" class="text-gray-800 dark:text-gray-200 font-medium"></p></div>
                        <div class="col-span-2"><p class="text-gray-500 dark:text-gray-400 font-semibold">Alamat</p><p id="modal-alamat" class="text-gray-800 dark:text-gray-200 font-medium"></p></div>
                        
                        {{-- Data Absensi di Modal --}}
                        <div class="col-span-2 border-t dark:border-gray-700 pt-4 mt-2 grid grid-cols-2 gap-x-6 gap-y-4">
                            <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Jam Masuk</p><p id="modal-jam-masuk" class="text-gray-800 dark:text-gray-200 font-bold"></p></div>
                            <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Jam Pulang</p><p id="modal-jam-pulang" class="text-gray-800 dark:text-gray-200 font-bold"></p></div>
                            <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Mulai Istirahat</p><p id="modal-jam-istirahat" class="text-gray-800 dark:text-gray-200 font-bold"></p></div>
                            <div><p class="text-gray-500 dark:text-gray-400 font-semibold">Selesai Istirahat</p><p id="modal-jam-kembali" class="text-gray-800 dark:text-gray-200 font-bold"></p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ... (Fungsi-fungsi JavaScript tidak berubah) ...
    function padZero(num) { return num.toString().padStart(2, '0'); }

    function updateLiveClock() {
        const timeEl = document.getElementById('time-display');
        const dateEl = document.getElementById('date-display');
        if (!timeEl || !dateEl) return;
        const now = new Date();
        timeEl.textContent = now.toLocaleTimeString('en-GB');
        dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    }

    function startCountdownTimer(slideElement) {
        const jamMasukStr = slideElement.dataset.jamMasuk;
        const jamPulangStr = slideElement.dataset.jamPulang;
        const timerDisplay = slideElement.querySelector('.durasi-timer');
        const progressBar = slideElement.querySelector('.bg-white.h-2.rounded-full');
        if (!timerDisplay || !progressBar || !jamMasukStr) {
            if (timerDisplay) timerDisplay.textContent = "Belum Masuk";
            if (progressBar) progressBar.style.width = '0%';
            return;
        }
        if (jamPulangStr) {
            timerDisplay.textContent = "Selesai";
            progressBar.style.width = '100%';
            return;
        }
        const targetWaktuPulang = new Date();
        targetWaktuPulang.setHours(17, 0, 0, 0);
        const jamMasuk = new Date();
        const timeParts = jamMasukStr.split(':');
        jamMasuk.setHours(timeParts[0], timeParts[1], timeParts[2], 0);

        const timerInterval = setInterval(() => {
            const now = new Date();
            const diffMs = targetWaktuPulang - now;
            const totalWorkDurationMs = targetWaktuPulang - jamMasuk;
            const elapsedDurationMs = now - jamMasuk;
            if (totalWorkDurationMs > 0 && elapsedDurationMs >= 0) {
                let percentage = (elapsedDurationMs / totalWorkDurationMs) * 100;
                progressBar.style.width = `${Math.min(percentage, 100)}%`;
            }
            if (diffMs <= 0) {
                clearInterval(timerInterval);
                timerDisplay.textContent = "Waktunya Pulang";
                progressBar.style.width = '100%';
                return;
            }
            const hours = Math.floor(diffMs / 3600000);
            const minutes = Math.floor((diffMs % 3600000) / 60000);
            const seconds = Math.floor((diffMs % 60000) / 1000);
            timerDisplay.textContent = `${padZero(hours)}:${padZero(minutes)}:${padZero(seconds)}`;
        }, 1000);
    }

    function setupModal() {
        const modal = document.getElementById('detail-modal');
        const modalContent = document.getElementById('modal-content');
        const closeModalButton = document.getElementById('close-modal-button');
        const detailButtons = document.querySelectorAll('.detail-button');
        if (!modal) return;

        function openModal() {
            modal.classList.remove('hidden');
            setTimeout(() => modalContent.classList.remove('scale-95', 'opacity-0'), 50);
        }
        function closeModal() {
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        detailButtons.forEach(button => {
            button.addEventListener('click', function() {
                const data = this.dataset;
                const modalFoto = document.getElementById('modal-foto');
                const modalInitialAvatar = document.getElementById('modal-initial-avatar');
                if (data.foto) {
                    modalFoto.src = data.foto;
                    modalFoto.classList.remove('hidden');
                    modalInitialAvatar.classList.add('hidden');
                } else {
                    document.getElementById('modal-initial').textContent = data.initial;
                    modalInitialAvatar.classList.remove('hidden');
                    modalFoto.classList.add('hidden');
                }
                document.getElementById('modal-nama').textContent = data.nama;
                document.getElementById('modal-email').textContent = data.email;
                document.getElementById('modal-nik').textContent = data.nik;
                document.getElementById('modal-jabatan').textContent = data.jabatan;
                document.getElementById('modal-status').textContent = data.status;
                document.getElementById('modal-bergabung').textContent = data.bergabung;
                document.getElementById('modal-kontak').textContent = data.kontak;
                document.getElementById('modal-alamat').textContent = data.alamat;
                document.getElementById('modal-jam-masuk').textContent = data.jamMasuk;
                document.getElementById('modal-jam-istirahat').textContent = data.jamIstirahat;
                document.getElementById('modal-jam-kembali').textContent = data.jamKembali;
                document.getElementById('modal-jam-pulang').textContent = data.jamPulang;
                openModal();
            });
        });
        closeModalButton.addEventListener('click', closeModal);
    }

    // Eksekusi
    updateLiveClock();
    setInterval(updateLiveClock, 1000);
    const absensiSliderEl = document.getElementById('absensi-slider');
    if (absensiSliderEl) {
        const slides = absensiSliderEl.querySelectorAll('.splide__slide[data-jam-masuk]');
        if (slides.length > 0) {
            new Splide(absensiSliderEl, { type: 'loop', perPage: 1, pagination: false, arrows: true }).mount();
            slides.forEach(slide => startCountdownTimer(slide));
        }
    }
    const tabelSliderEl = document.getElementById('tabel-karyawan-slider');
    if (tabelSliderEl && tabelSliderEl.querySelectorAll('.splide__slide').length > 0) {
        new Splide(tabelSliderEl, { type: 'slide', perPage: 1, pagination: false, arrows: true, drag: true }).mount();
    }
    setupModal();
});
</script>
@endpush
</x-app-layout>

