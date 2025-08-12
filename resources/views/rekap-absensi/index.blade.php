<x-app-layout>
    {{-- Slot untuk judul halaman yang akan muncul di header layout --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Absensi Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Judul dan Keterangan --}}
                    <h3 class="text-lg font-medium text-gray-900">Rekap Absensi Karyawan</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Pantauan absensi karyawan kini dalam genggaman. Lihat siapa yang hadir, siapa yang izin, dan tetap produktif!
                    </p>

                    {{-- Legend / Keterangan Status --}}
                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2">
                        <span class="font-bold text-sm">Keterangan:</span>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>Hadir</div>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></span>Terlambat</div>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-blue-500 mr-2"></span>Izin</div>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-gray-500 mr-2"></span>Sakit</div>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>Alpha</div>
                        <div class="flex items-center text-sm"><span class="w-3 h-3 rounded-full bg-purple-500 mr-2"></span>Cuti</div>
                    </div>

                    {{-- Filter Form --}}
                    <form action="{{ route('rekap.absensi') }}" method="GET" class="mt-6">
                        <div class="flex flex-wrap items-end gap-4">
                            {{-- Filter Bulan & Tahun --}}
                            <div>
                                <label for="bulan" class="block text-sm font-medium text-gray-700">Bulan</label>
                                <select name="bulan" id="bulan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                                        <option value="{{ $bulan }}" {{ $selectedBulan == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tahun" class="block text-sm font-medium text-gray-700">Tahun</label>
                                <select name="tahun" id="tahun" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                     @for ($i = now()->year; $i >= now()->year - 5; $i--)
                                        <option value="{{ $i }}" {{ $selectedTahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Ganti</button>
                            
                            {{-- Kolom Pencarian --}}
                            <div class="ml-auto">
                                <label for="search" class="block text-sm font-medium text-gray-700">Cari Karyawan</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" class="mt-1 block w-full sm:w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Nama, NIK, Dept...">
                            </div>
                        </div>
                    </form>
                    
                    {{-- Tabel Rekap --}}
                    <div class="mt-6 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full border-separate border-spacing-0">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="sticky left-0 z-10 border-b border-gray-300 bg-gray-50 bg-opacity-75 px-3 py-3.5 text-left text-sm font-semibold text-gray-900 backdrop-blur backdrop-filter" rowspan="2">Nama</th>
                                            <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-left text-sm font-semibold text-gray-900" rowspan="2">NIK</th>
                                            <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-left text-sm font-semibold text-gray-900" rowspan="2">Department</th>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-center text-sm font-semibold text-gray-900" colspan="5">Minggu ke {{ $i }}</th>
                                            @endfor
                                        </tr>
                                        <tr>
                                            @for ($i = 1; $i <= 5; $i++)
                                                @for ($j = 1; $j <= 5; $j++)
                                                    <th scope="col" class="border-b border-gray-300 px-3 py-2 text-center text-sm font-semibold text-gray-900">{{ $j }}</th>
                                                @endfor
                                            @endfor
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @forelse ($karyawan as $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="sticky left-0 z-10 border-b border-gray-200 bg-white bg-opacity-75 px-3 py-4 text-sm font-medium text-gray-900 backdrop-blur backdrop-filter">
                                                    <div class="flex items-center">
                                                        <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($item['nama']) }}&background=random&color=fff" alt="">
                                                        <div class="ml-3">
                                                            <div class="font-medium">{{ $item['nama'] }}</div>
                                                            <div class="text-xs text-gray-500">{{ $item['email'] }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="whitespace-nowrap border-b border-gray-200 px-3 py-4 text-sm text-gray-500">{{ $item['nik'] }}</td>
                                                <td class="whitespace-nowrap border-b border-gray-200 px-3 py-4 text-sm text-gray-500">
                                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                                        {{ $item['department'] }}
                                                    </span>
                                                </td>

                                                {{-- Kolom Absensi --}}
                                                @php
                                                    $absensiKaryawan = $rekapAbsensi[$item['id']] ?? [];
                                                @endphp
                                                @for ($minggu = 1; $minggu <= 5; $minggu++)
                                                    @for ($hari = 1; $hari <= 5; $hari++)
                                                        @php
                                                            $status = $absensiKaryawan[$minggu][$hari] ?? 'N/A';
                                                            $iconClass = '';
                                                            switch ($status) {
                                                                case 'Hadir': $iconClass = 'fa-solid fa-circle-check text-green-500'; break;
                                                                case 'Terlambat': $iconClass = 'fa-solid fa-clock text-yellow-500'; break;
                                                                case 'Izin': $iconClass = 'fa-solid fa-circle-info text-blue-500'; break;
                                                                case 'Sakit': $iconClass = 'fa-solid fa-head-side-cough text-gray-500'; break;
                                                                case 'Cuti': $iconClass = 'fa-solid fa-calendar-alt text-purple-500'; break;
                                                                case 'Alpha': $iconClass = 'fa-solid fa-circle-xmark text-red-500'; break;
                                                            }
                                                        @endphp
                                                        <td class="whitespace-nowrap border-b border-gray-200 px-3 py-4 text-center text-lg">
                                                            @if($iconClass)
                                                                {{-- Pastikan Anda sudah load Font Awesome --}}
                                                                <i class="{{ $iconClass }}" title="{{ $status }}"></i>
                                                            @endif
                                                        </td>
                                                    @endfor
                                                @endfor
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="28" class="border-b border-gray-200 px-3 py-10 text-center text-sm text-gray-500">
                                                    Tidak ada data karyawan ditemukan.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $karyawan->appends(request()->except('page'))->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
    
    {{-- Tambahkan script Font Awesome di layout utama Anda jika belum ada --}}
    {{-- <script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script> --}}

</x-app-layout>