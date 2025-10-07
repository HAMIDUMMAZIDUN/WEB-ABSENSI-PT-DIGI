<x-app-layout>
    <x-slot name="title">
        Rekap Absensi Karyawan
    </x-slot>

    {{-- Slot untuk judul halaman yang akan muncul di header layout --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Absensi Karyawan') }}
        </h2>
    </x-slot>

    {{-- [BARU] Menambahkan style untuk warna status --}}
    <x-slot name="styles">
        <style>
            .status-H { background-color: #d1fae5; } /* bg-green-100 */
            .status-T { background-color: #fef3c7; } /* bg-yellow-100 */
            .status-I { background-color: #dbeafe; } /* bg-blue-100 */
            .status-S { background-color: #f3f4f6; } /* bg-gray-100 */
            .status-C { background-color: #ede9fe; } /* bg-purple-100 */
            .status-A { background-color: #fee2e2; } /* bg-red-100 */
        </style>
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

                    {{-- Form Filter Bulan dan Tahun --}}                    
                    <form action="{{ route('rekap.absensi') }}" method="GET" class="mt-6" id="filterForm">
                        <div class="flex flex-wrap items-end gap-4">
                            
                            {{-- Filter Bulan --}}
                            <div>
                                <label for="bulan" class="block text-sm font-medium text-gray-700">Bulan</label>
                                <select name="bulan" id="bulan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                                        <option value="{{ $bulan }}" @if($selectedBulan == $bulan) selected @endif>{{ $bulan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            {{-- Filter Tahun --}}
                            <div>
                                <label for="tahun" class="block text-sm font-medium text-gray-700">Tahun</label>
                                <select name="tahun" id="tahun" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @for ($i = now()->year; $i >= now()->year - 5; $i--)
                                        <option value="{{ $i }}" @if($selectedTahun == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            
                            {{-- Tombol Unduh PDF --}}
                            <a href="{{ route('rekap.absensi.pdf', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600">
                                Unduh PDF
                            </a>
                            
                            {{-- Kolom Pencarian --}}
                            <div class="ml-auto">
                                <label for="search" class="block text-sm font-medium text-gray-700">Cari Karyawan</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" class="mt-1 block w-full sm:w-64 rounded-md border-gray-300 shadow-sm" placeholder="Nama, NIK, Bagian...">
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
                                            <th scope="col" class="sticky left-0 z-10 border-b border-gray-300 bg-gray-50 bg-opacity-75 px-3 py-3.5 text-left text-sm font-semibold text-gray-900 backdrop-blur backdrop-filter" rowspan="2">Nama Karyawan</th>
                                            <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-left text-sm font-semibold text-gray-900" rowspan="2">No Telepon</th>
                                            <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-left text-sm font-semibold text-gray-900" rowspan="2">Bagian</th>
                                            {{-- [DIUBAH] Loop hanya sampai 4 minggu --}}
                                            @for ($i = 1; $i <= 4; $i++)
                                                <th scope="col" class="border-b border-gray-300 px-3 py-3.5 text-center text-sm font-semibold text-gray-900" colspan="5">Minggu ke {{ $i }}</th>
                                            @endfor
                                        </tr>
                                        <tr>
                                            {{-- [DIUBAH] Loop hanya sampai 4 minggu --}}
                                            @for ($i = 1; $i <= 4; $i++)
                                                @for ($j = 1; $j <= 5; $j++)
                                                    <th scope="col" class="border-b border-gray-300 px-3 py-2 text-center text-sm font-semibold text-gray-900">{{ $j }}</th>
                                                @endfor
                                            @endfor
                                        </tr>
                                    </thead>
                                   <tbody class="bg-white">
                                    @forelse ($karyawan as $item)
                                        <tr class="hover:bg-gray-50">
                                            {{-- KOLOM NAMA KARYAWAN --}}
                                            <td class="sticky left-0 z-10 border-b border-gray-200 bg-white bg-opacity-75 px-3 py-4 text-sm font-medium text-gray-900 backdrop-blur backdrop-filter">
                                                <div class="flex items-center">
                                                    {{-- Foto atau Inisial --}}
                                                    @if($item->foto && Storage::disk('public')->exists($item->foto))
                                                    {{-- JIKA FOTO ADA, tampilkan gambar bulat --}}
                                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama_karyawan }}" class="w-10 h-10 rounded-full object-cover">
                                                    @else
                                                        {{-- JIKA FOTO TIDAK ADA, tampilkan inisial nama --}}
                                                        <div class="w-10 h-10 rounded-full bg-emerald-200 flex items-center justify-center">
                                                            <span class="font-bold text-lg text-emerald-700">
                                                                {{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}
                                                            </span>
                                                        </div>
                                                    @endif

                                                    {{-- Nama dan Email --}}
                                                    <div class="ml-3">
                                                        <div class="font-medium">{{ $item->nama_karyawan }}</div> 
                                                        <div class="text-xs text-gray-500">{{ $item->email }}</div>
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- KOLOM NO TELEPON --}}
                                            <td class="whitespace-nowrap border-b border-gray-200 px-3 py-4 text-sm text-gray-500">
                                                {{ $item->kontak }}
                                            </td>

                                            {{-- KOLOM BAGIAN (INI YANG DIPERBAIKI) --}}
                                            <td class="whitespace-nowrap border-b border-gray-200 px-3 py-4 text-sm text-gray-900">
                                                @php
                                                    $deptColors = [
                                                        'IT Support'  => 'bg-red-100 text-red-800',
                                                        'Finance'     => 'bg-blue-100 text-blue-800',
                                                        'HRD'         => 'bg-green-100 text-green-800',
                                                        'Marketing'   => 'bg-orange-100 text-orange-800',
                                                        'Sales'       => 'bg-purple-100 text-purple-800',
                                                        'Engineering' => 'bg-yellow-100 text-yellow-800',
                                                        'Product'     => 'bg-indigo-100 text-indigo-800',
                                                        'Operations'  => 'bg-teal-100 text-teal-800',
                                                    ];
                                                    $currentDeptColorClass = $deptColors[$item->bagian] ?? 'bg-gray-100 text-gray-800';
                                                @endphp
                                                {{-- Menampilkan badge dengan warna yang sesuai --}}
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ $currentDeptColorClass }}">
                                                    {{ $item->bagian }}
                                                </span>
                                            </td>
                                            
                                        {{-- KOLOM ABSENSI --}}
                                            @php
                                                $absensiKaryawan = $rekapAbsensi[$item->id] ?? [];
                                            @endphp
                                            {{-- [DIUBAH] Loop hanya sampai 4 minggu --}}
                                            @for ($minggu = 1; $minggu <= 4; $minggu++)
                                                @for ($hari = 1; $hari <= 5; $hari++)
                                                    @php
                                                        $status = $absensiKaryawan[$minggu][$hari] ?? '-';
                                                        $statusSingkat = '-';
                                                        $statusClass = 'status-A'; // Default ke Alpha/Kosong
                                                        
                                                        if ($status !== '-') {
                                                            $singkatan = strtoupper(substr($status, 0, 1));
                                                            $statusSingkat = $singkatan;
                                                            $statusClass = 'status-' . $singkatan;
                                                        }
                                                    @endphp
                                                    {{-- [DIUBAH] Menambahkan class untuk pewarnaan --}}
                                                    <td class="border-b border-gray-200 py-4 text-center text-sm font-semibold {{ $statusClass }}">
                                                        {{ $statusSingkat }}
                                                    </td>
                                                @endfor
                                            @endfor
                                        </tr>
                                    @empty
                                        <tr>
                                            {{-- [DIUBAH] Colspan disesuaikan --}}
                                            <td colspan="23" class="border-b border-gray-200 px-3 py-10 text-center text-sm text-gray-500">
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
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const bulanSelect = document.getElementById('bulan');
        const tahunSelect = document.getElementById('tahun');

        function submitForm() {
            // Menghindari submit ganda jika form sudah disubmit
            if (filterForm.dataset.submitted) return;
            filterForm.dataset.submitted = 'true';
            filterForm.submit();
        }

        if (filterForm && bulanSelect && tahunSelect) {
            bulanSelect.addEventListener('change', submitForm);
            tahunSelect.addEventListener('change', submitForm);
        }
    });
    </script>
</x-app-layout>
