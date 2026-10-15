<x-app-layout>
    <x-slot name="title">
        Karyawan Management
    </x-slot>

    {{-- Header Halaman --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Daftar Karyawan</h2>
                <p class="text-gray-500 dark:text-gray-400">Kelola data seluruh karyawan perusahaan.</p>
            </div>
        </div>
    </x-slot>

    {{-- Container Utama untuk Konten --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
        {{-- Header Card dengan Search Form --}}
        <div class="sticky top-0 z-20 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 rounded-t-lg p-4 sm:p-6">
            {{-- [RESPONSIVE] Dibuat menumpuk di mobile (flex-col) dan berdampingan di layar lebih besar (md:flex-row) --}}
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-green-100 dark:bg-green-700/20 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.125-1.274-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.125-1.274.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Total Karyawan: {{ $totalEmployees }}</h3>
                </div>
                
                <form action="{{ route('karyawan.index') }}" method="GET" id="searchForm" class="w-full md:w-auto">
                    <div class="relative">
                        <input type="text" name="search" id="searchInput" placeholder="Cari karyawan..."
                               {{-- [RESPONSIVE] Input search dibuat full-width di mobile --}}
                               class="w-full md:w-64 pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white dark:bg-gray-700"
                               value="{{ $search ?? '' }}">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Konten Utama (Tombol Tambah & Tabel) --}}
        <div class="p-4 sm:p-6">
            @if(Auth::user()?->isAdmin())
            <div class="flex justify-end mb-4">
                <a href="{{ route('karyawan.create') }}" class="flex items-center px-6 py-3 space-x-2 font-semibold text-white bg-emerald-600 rounded-lg shadow-md hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>Tambah Data</span>
                </a>
            </div>
            @endif

            <div id="karyawan-data-container" class="overflow-x-auto">
                <div id="loading-indicator" style="display: none;" class="text-center p-8">
                    <p class="text-gray-500 dark:text-gray-400">Mencari...</p>
                </div>
                @include('karyawan.karyawan-table', ['employees' => $employees])
            </div>
            
            <div class="mt-4">
                {{ $employees->links() }}
            </div>
        </div>
    </div>
    
    {{-- ========================================================== --}}
    {{-- BAGIAN BARU: Tambahkan library SweetAlert di sini --}}
    {{-- ========================================================== --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // ==========================================================
            // BAGIAN BARU: Script untuk menampilkan notifikasi sukses
            // ==========================================================
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    timer: 2500,
                    showConfirmButton: false
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#10b981'
                });
            @endif
            // ==========================================================

            const searchInput = document.getElementById('searchInput');
            const tableContainer = document.getElementById('karyawan-data-container');
            const loadingIndicator = document.getElementById('loading-indicator');
            let debounceTimer;

            function fetchData(url) {
                loadingIndicator.style.display = 'block';
                // Sembunyikan hanya tabelnya, bukan seluruh container
                const tableElement = tableContainer.querySelector('table');
                if(tableElement) tableElement.style.display = 'none';

                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    tableContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    loadingIndicator.style.display = 'none';
                    if(tableElement) tableElement.style.display = 'table';
                });
            }

            searchInput.addEventListener('keyup', function () {
                clearTimeout(debounceTimer);
                const query = this.value;
                const url = `{{ route('karyawan.index') }}?search=${query}`;

                debounceTimer = setTimeout(() => {
                    fetchData(url);
                }, 500);
            });

            tableContainer.addEventListener('click', function(event) {
                if (event.target.tagName === 'A' && event.target.closest('.pagination')) {
                    event.preventDefault();
                    const url = event.target.href;
                    if (url) {
                        fetchData(url);
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>