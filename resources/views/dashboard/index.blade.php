<x-app-layout>
    @php
    // The $deptColors array is kept so you can use it later
    $deptColors = [
        'IT Support' => 'bg-red-500 text-white',
        'Finance' => 'bg-blue-500 text-white',
        'HRD' => 'bg-green-500 text-white',
        'Marketing' => 'bg-orange-500 text-white',
        'Sales' => 'bg-purple-500 text-white',
        'Engineering' => 'bg-yellow-500 text-white',
        'Product' => 'bg-indigo-500 text-white',
        'Operations' => 'bg-green-500 text-white',
        ];
    @endphp

    <div class="space-y-8">
        {{-- Top Section: Illustration & Attendance Status --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left Column: Illustration --}}
            <div class="lg:col-span-2 bg-green-500/20 rounded-2xl p-6 flex items-center justify-center min-h-[260px]">
                <div class="text-center">
                    {{-- Change to your image path --}}
                    <img src="images/animedashboard.png" alt="Employee Attendance Illustration" class="max-w-xs mx-auto -mb-4">
                </div>
            </div>

            {{-- Right Column: Time & Attendance Slider --}}
            <div class="space-y-6">

                {{-- Time & Date Card --}}
                <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-200/50 flex flex-col items-center text-center">
                    <p id="date-display" class="font-semibold text-gray-500 tracking-wide">Loading date...</p>
                    <p id="time-display" class="text-5xl font-bold text-gray-800 my-2">00:00:00</p>
                </div>

                <div id="absensi-slider" class="splide bg-gradient-to-br from-emerald-500 to-green-600 text-white rounded-2xl shadow-lg shadow-emerald-500/40 overflow-hidden relative">
                    <div class="splide__track">
                        <ul class="splide__list" style="display: flex;">
                            @if(isset($karyawanWithAbsensi) && !$karyawanWithAbsensi->isEmpty())
                                @foreach($karyawanWithAbsensi as $karyawan)
                                    {{-- Check if this employee has attendance data for today --}}
                                    @if($karyawan->absensiHariIni)
                                        <li class="splide__slide"
                                            {{-- Get time data from the absensiHariIni relation --}}
                                            data-jam-masuk="{{ $karyawan->absensiHariIni->jam_masuk }}"
                                            data-jam-pulang="{{ $karyawan->absensiHariIni->jam_pulang }}">

                                            <div class="p-6">
                                                <h3 class="font-bold text-xl mb-3">Waktu Masuk & Pulang</h3>
                                                <div class="space-y-1 min-h-[90px]">
                                                    <p class="font-semibold text-lg truncate" title="{{ $karyawan->nama_karyawan }}">{{ $karyawan->nama_karyawan }}</p>

                                                    {{-- Display clock-in time from the relation --}}
                                                    <p class="text-sm text-white/90">
                                                        Tercatat Masuk pada <strong>{{ \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_masuk)->format('H:i:s') }}</strong>
                                                    </p>

                                                    {{-- Check and display clock-out time from the relation --}}
                                                    @if($karyawan->absensiHariIni->jam_pulang)
                                                        <p class="text-sm text-white/90">
                                                            Tercatat Pulang pada <strong>{{ \Carbon\Carbon::parse($karyawan->absensiHariIni->jam_pulang)->format('H:i:s') }}</strong>
                                                        </p>
                                                    @else
                                                        <p class="text-sm text-white/90">Belum keluar jam kerja</p>
                                                    @endif
                                                </div>
                                                <div class="mt-5">
                                                    <span class="text-xs font-medium text-white/80">Sisa waktu kerja hari ini</span>

                                                    <div class="durasi-timer font-mono text-2xl font-bold tracking-wider my-1">
                                                        00:00:00
                                                    </div>

                                                    <div class="w-full bg-white/30 rounded-full h-2">
                                                        {{-- Progress bar logic might need adjustment in the controller if necessary --}}
                                                        <div class="bg-white h-2 rounded-full transition-all duration-500" style="width: 50%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            @else
                                <li class="splide__slide">
                                    <div class="p-6 text-center flex items-center justify-center min-h-[218px]">
                                        <div>
                                            <p class="font-semibold text-lg">Attendance data not found.</p>
                                            <p class="text-sm text-white/90 mt-1">Variable not sent from controller.</p>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Section: Employee Table with Slider --}}
        <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4">Daftar Kehadiran Karyawan Hari Ini</h3>
             <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-4 mb-6">
                {{-- Kotak Input untuk Pencarian Nama --}}
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="search"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm shadow-sm"
                        placeholder="Cari nama karyawan..."
                        value="{{ request('search') }}"
                    >
                </div>

                {{-- Tombol Cari --}}
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                    Cari
                </button>
            </form>
            <div id="tabel-karyawan-slider" class="splide relative">
                <div class="splide__track">
                    <ul class="splide__list">

                        {{-- Grouping employee data per 10 people --}}
                        @forelse (($karyawanWithAbsensi ?? collect())->chunk(10) as $chunk)
                        <li class="splide__slide">
                            <div class="bg-white rounded-2xl shadow-sm p-6 overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <tr>
                                            <th scope="col" class="py-3 px-6 w-12 text-center">No</th>
                                            <th scope="col" class="py-3 px-6">Nama Karyawan</th>
                                            <th scope="col" class="py-3 px-6">Bagian</th>
                                            <th scope="col" class="py-3 px-6">Tanggal</th>
                                            <th scope="col" class="py-3 px-6">Waktu masuk</th>
                                            <th scope="col" class="py-3 px-6">Waktu Pulang</th>
                                            <th scope="col" class="py-3 px-6">Detail</th>
                                        </tr>
                                    </thead>

                                    {{-- Employee attendance list content --}}
                                    <tbody>
                                        @foreach ($chunk as $item)
                                        <tr class="@if($loop->odd) bg-white @else bg-emerald-50 @endif border-b hover:bg-emerald-100 transition-colors duration-200">
                                            <td class="py-4 px-6 font-medium text-gray-900 text-center">
                                                {{ ($loop->parent->index * 10) + $loop->iteration }}
                                            </td>
                                            <td class="py-4 px-6">
                                               <div class="flex items-center space-x-3">                                             
                                               @if($item->foto && $item->foto !== 'photos/karyawan/default.png')
                                                    {{-- JIKA FOTO ADA, tampilkan gambar bulat --}}
                                                    <img src="{{ asset($item->foto) }}" alt="Foto {{ $item->nama_karyawan }}" class="w-10 h-10 rounded-full object-cover">
                                                @else
                                                    {{-- JIKA FOTO TIDAK ADA, tampilkan inisial nama --}}
                                                    <div class="w-10 h-10 rounded-full bg-emerald-200 flex items-center justify-center">
                                                        <span class="font-bold text-lg text-emerald-700">
                                                            {{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}
                                                        </span>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="font-semibold text-gray-900">{{ $item->nama_karyawan }}</div>
                                                    <div class="text-xs text-gray-500">{{ $item->email }}</div>
                                                </div>
                                               </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                @php
                                                    // Use the $deptColors map with the correct variable '$item'
                                                    $colorClass = $deptColors[$item->bagian] ?? 'bg-gray-200 text-gray-800';
                                                @endphp
                                                {{-- This creates a colored badge for the department --}}
                                                <span class="px-3 py-1 text-xs font-semibold leading-tight rounded-full {{ $colorClass }}">
                                                    {{ $item->bagian }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-6 font-medium text-gray-800">{{ now()->format('d/m/Y') }}</td>
                                            <td class="py-4 px-6 font-medium text-gray-800">
                                                {{-- Check if today's attendance data exists, then show clock-in time --}}
                                                @if($item->absensiHariIni)
                                                {{ \Carbon\Carbon::parse($item->absensiHariIni->jam_masuk)->format('H:i:s') }}
                                                @else
                                                    --:--
                                                @endif
                                            </td>
                                            <td class="py-4 px-6 font-medium text-gray-800">
                                                {{-- Check if clock-out time exists, then show it --}}
                                                @if($item->absensiHariIni && $item->absensiHariIni->jam_pulang)
                                                {{ \Carbon\Carbon::parse($item->absensiHariIni->jam_pulang)->format('H:i:s') }}
                                                @else
                                                    --:--
                                                @endif
                                            </td>
                                            <td class="py-4 px-6">
                                                {{-- Detail Pop-up --}}
                                                <button class="detail-button bg-green-100 text-green-700 text-xs font-bold py-2 px-4 rounded-lg hover:bg-green-200"
                                                data-nama="{{ $item->nama_karyawan }}"
                                                data-email="{{ $item->email }}"

                                                {{-- NEW LOGIC FOR PHOTO & INITIAL --}}
                                                data-foto="{{ ($item->foto && $item->foto !== 'photos/karyawan/default.png') ? asset($item->foto) : '' }}"
                                                data-initial="{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}"

                                                data-nik="{{ $item->nik }}"
                                                data-jabatan="{{ $item->bagian }}"
                                                data-status="{{ $item->status }}"
                                                data-bergabung="{{ \Carbon\Carbon::parse($item->tanggal_bergabung)->isoFormat('D MMMM YYYY') }}"
                                                data-kontak="{{ $item->kontak }}"
                                                data-alamat="{{ $item->alamat }}">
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
                            <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
                                <p class="text-gray-500 font-semibold">Tidak ada karyawan yang ditemukan.</p>
                                <p class="text-gray-400 text-sm mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                            </div>
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all duration-300 scale-95 opacity-0" id="modal-content">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-xl font-bold text-gray-800">Employee Detail</h3>
                <button id="close-modal-button" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1 flex flex-col items-center text-center">
                        {{-- 1. Employee Photo (to be displayed if it exists) --}}
                        <img id="modal-foto" src="" alt="Foto Karyawan" class="w-32 h-32 rounded-full object-cover border-4 border-emerald-200 shadow-md">

                        {{-- 2. Initial Avatar (added and hidden by default) --}}
                        <div id="modal-initial-avatar" class="hidden w-32 h-32 rounded-full bg-emerald-200 flex items-center justify-center border-4 border-emerald-200 shadow-md">
                            <span id="modal-initial" class="font-bold text-5xl text-emerald-700"></span>
                        </div>

                        <h4 id="modal-nama" class="mt-4 text-xl font-bold text-gray-900">Employee Name</h4>
                        <p id="modal-email" class="text-sm text-gray-500">employee@email.com</p>
                    </div>

                    <div class="md:col-span-2 grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div>
                            <p class="text-gray-500 font-semibold">NIK</p>
                            <p id="modal-nik" class="text-gray-800 font-medium">1234567890</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-semibold">Bagian</p>
                            <p id="modal-jabatan" class="text-gray-800 font-medium">Employee Position</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-semibold">Status</p>
                            <p id="modal-status" class="text-gray-800 font-medium capitalize">Status</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-semibold">Waktu Masuk</p>
                            <p id="modal-bergabung" class="text-gray-800 font-medium">01 January 2025</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-semibold">Kontak</p>
                            <p id="modal-kontak" class="text-gray-800 font-medium">08123456789</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-gray-500 font-semibold">Alamat</p>
                            <p id="modal-alamat" class="text-gray-800 font-medium">Full employee address.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==================================================
    // PART 1: COLLECTION OF ALL FUNCTIONS
    // ==================================================

    /**
     * Function to add a leading zero if the number is < 10.
     * Example: 7 -> "07"
     */
    function padZero(num) {
        return num.toString().padStart(2, '0');
    }

    /**
     * Function to update the live clock & date in the top right corner.
     */
    function updateLiveClock() {
        const timeEl = document.getElementById('time-display');
        const dateEl = document.getElementById('date-display');
        if (!timeEl || !dateEl) return;

        const now = new Date();
        // Using 'en-GB' locale for HH:MM:SS format
        timeEl.textContent = now.toLocaleTimeString('en-GB');
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        // Using 'id-ID' for Indonesian date format
        dateEl.textContent = now.toLocaleDateString('id-ID', dateOptions);
    }


    /**
     * Function to start the remaining work time countdown timer.
     * @param {HTMLElement} slideElement - The slide element containing attendance data.
     */
    function startCountdownTimer(slideElement) {
        const jamMasukStr = slideElement.dataset.jamMasuk;
        const jamPulangStr = slideElement.dataset.jamPulang;
        const timerDisplay = slideElement.querySelector('.durasi-timer');
        const progressBar = slideElement.querySelector('.bg-white.h-2.rounded-full');

        if (!timerDisplay || !progressBar) return;

        // --- DEFINE TARGET CLOCK-OUT TIME HERE ---
        const JAM_PULANG_TARGET = 17; // 5 PM
        const MENIT_PULANG_TARGET = 0;  // 00 minutes
        // -------------------------------------------
        
        const jamMasuk = new Date(jamMasukStr.replace(" ", "T"));
        const targetWaktuPulang = new Date();
        targetWaktuPulang.setHours(JAM_PULANG_TARGET, MENIT_PULANG_TARGET, 0, 0);

        if (!jamMasukStr) {
            timerDisplay.textContent = "Not Clocked In";
            progressBar.style.width = '0%';
            return;
        }

        if (jamPulangStr) {
            const jamPulang = new Date(jamPulangStr.replace(" ", "T"));
            const diffMs = jamPulang - jamMasuk;
            
            if (diffMs > 0) {
                const hours = Math.floor(diffMs / 3600000);
                const minutes = Math.floor((diffMs % 3600000) / 60000);
                timerDisplay.textContent = `${padZero(hours)}J ${padZero(minutes)}M`;
            } else {
                timerDisplay.textContent = "Finished";
            }
            
            progressBar.style.width = '100%';
            progressBar.classList.add('bg-blue-300');
            return;
        }

        const timerInterval = setInterval(() => {
            const now = new Date();
            const diffMs = targetWaktuPulang - now;
            
            const totalWorkDurationMs = targetWaktuPulang - jamMasuk;
            const elapsedDurationMs = now - jamMasuk;

            if (totalWorkDurationMs > 0 && elapsedDurationMs > 0) {
                let percentage = (elapsedDurationMs / totalWorkDurationMs) * 100;
                percentage = Math.min(percentage, 100);
                progressBar.style.width = `${percentage}%`;
            } else {
                progressBar.style.width = '0%';
            }

            if (diffMs <= 0) {
                clearInterval(timerInterval);
                timerDisplay.textContent = "Time to Go Home";
                progressBar.style.width = '100%';
                return;
            }

            const hours = Math.floor(diffMs / 3600000);
            const minutes = Math.floor((diffMs % 3600000) / 60000);
            const seconds = Math.floor((diffMs % 60000) / 1000);

            timerDisplay.textContent = `${padZero(hours)}:${padZero(minutes)}:${padZero(seconds)}`;
        }, 1000);
    }

    /**
     * Function to set up and handle the employee detail modal.
     */
    function setupModal() {
        const modal = document.getElementById('detail-modal');
        const modalContent = document.getElementById('modal-content');
        const closeModalButton = document.getElementById('close-modal-button');
        const detailButtons = document.querySelectorAll('.detail-button');
        
        if (!modal) return;

        function openModal() {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
            }, 50);
        }

        function closeModal() {
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        detailButtons.forEach(button => {
            button.addEventListener('click', function() {
                const data = this.dataset;

                // Get modal elements
                const modalFoto = document.getElementById('modal-foto');
                const modalInitialAvatar = document.getElementById('modal-initial-avatar');
                const modalInitial = document.getElementById('modal-initial');
                
                // Check if there is an actual photo URL
                if (data.foto) {
                    // If YES, show the img element and hide the initial avatar
                    modalFoto.src = data.foto;
                    modalFoto.classList.remove('hidden');
                    modalInitialAvatar.classList.add('hidden');
                } else {
                    // If NO, show the initial avatar and hide the img element
                    modalInitial.textContent = data.initial;
                    modalInitialAvatar.classList.remove('hidden');
                    modalFoto.classList.add('hidden');
                }

                // Populate other data as usual
                document.getElementById('modal-nama').textContent = data.nama;
                document.getElementById('modal-email').textContent = data.email;
                document.getElementById('modal-nik').textContent = data.nik;
                document.getElementById('modal-jabatan').textContent = data.jabatan;
                document.getElementById('modal-status').textContent = data.status;
                document.getElementById('modal-bergabung').textContent = data.bergabung;
                document.getElementById('modal-kontak').textContent = data.kontak;
                document.getElementById('modal-alamat').textContent = data.alamat;
                
                openModal();
            });
        });
        closeModalButton.addEventListener('click', closeModal);
    }

    // ==================================================
    // PART 2: EXECUTING ALL FUNCTIONS
    // ==================================================
    
    // 1. Run the live clock
    updateLiveClock();
    setInterval(updateLiveClock, 1000);

    // 2. Initialize the attendance slider AND the timer within it
    const absensiSliderEl = document.getElementById('absensi-slider');
    if (absensiSliderEl) {
        const slides = absensiSliderEl.querySelectorAll('.splide__slide[data-jam-masuk]');
        if (slides.length > 0) {
            new Splide(absensiSliderEl, { type: 'loop', perPage: 1, pagination: false, arrows: true }).mount();
            slides.forEach(slide => {
                startCountdownTimer(slide);
            });
        }
    }

    // 3. Initialize the employee table slider
    const tabelSliderEl = document.getElementById('tabel-karyawan-slider');
    if (tabelSliderEl && tabelSliderEl.querySelectorAll('.splide__slide').length > 0) { // <-- UBAH DI SINI
    new Splide(tabelSliderEl, { type: 'slide', perPage: 1, pagination: false, arrows: true, drag: true }).mount();
}

    // 4. Initialize modal logic
    setupModal();

});
</script>

</x-app-layout>