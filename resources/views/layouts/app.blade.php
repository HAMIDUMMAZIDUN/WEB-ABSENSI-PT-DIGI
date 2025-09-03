<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PT.DIGI TEKNO INDONESIA') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script>
        // Konfigurasi Tailwind
        tailwind.config = {
            darkMode: 'class', 
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        }

        // Skrip Tema yang Diperbaiki untuk mencegah FOUC (Flash of Unstyled Content)
        ;(function() {
            const theme = localStorage.getItem('theme') || '{{ Auth::user()?->settings['theme'] ?? 'light' }}';

            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="font-sans antialiased">
    <div class="flex h-screen bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200">

        <aside class="w-64 flex-shrink-0 flex flex-col bg-white dark:bg-gray-800 p-4">
            <div class="px-4 py-2 mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">PT.DIGI TEKNO INDONESIA</h1>
            </div>
            <nav class="flex-grow space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="ml-3 font-semibold">Dashboard</span>
            </a>
            
            <a href="{{ route('karyawan.index') }}"  class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.*') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm6-11a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="ml-3 font-semibold">Karyawan</span>
            </a>
            
            <a href="{{ route('rekap.absensi') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('rekap.absensi') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span class="ml-3 font-semibold">Rekap Absensi</span>
            </a>
            
            <a href="{{ route('kehadiran.scan.show') }}"  class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('kehadiran.scan.show') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="ml-3 font-semibold">Scan Kehadiran</span>
            </a>
            
            <a href="{{ route('keterangan.kehadiran') }}"  class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('keterangan.kehadiran') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="ml-3 font-semibold">Keterangan Kehadiran</span>
            </a>
            
            <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('settings.index') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="ml-3 font-semibold">Setting</span>
            </a>
        </nav>

            <div class="mt-auto">
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center w-full px-4 py-3 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="ml-3 font-semibold">Log out</span>
                    </a>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            {{ $slot }}
        </main>

        <aside class="w-80 flex-shrink-0 hidden lg:block p-6">
            <div class="flex items-center justify-end space-x-4 mb-10">
                <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->username }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->name }}</p>
                    </div>
                    
                    @if(Auth::user()->foto)
                        {{-- Jika pengguna punya foto, tampilkan dari folder public/images --}}
                        <img src="{{ asset('images/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-12 h-12 rounded-full object-cover">
                    @else
                        {{-- Jika tidak ada foto, tampilkan inisial nama (bagian ini sudah benar) --}}
                        <div class="w-12 h-12 rounded-full bg-emerald-200 flex items-center justify-center">
                            <span class="font-bold text-lg text-emerald-700">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </a>
            </div>

            <!--nampilin kalender-->
            <div x-data="calendar()" x-init="init()" class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <select x-model.number="month" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <template x-for="(monthName, index) in monthOptions" :key="index">
                                <option :value="index" x-text="monthName"></option>
                            </template>
                        </select>                       
                    </div>

                    <div class="text-gray-500 dark:text-gray-400">
                        <button @click="changeMonth(-1)" type="button" class="p-1 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </button>
                        <button @click="changeMonth(1)" type="button" class="p-1 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-sm">
                    <template x-for="day in dayNames" :key="day"><div class="font-semibold text-gray-400" x-text="day"></div></template>
                    
                    <template x-for="blankday in blankDays"><div></div></template>
                    
                    <template x-for="day in daysInMonth" :key="day">
                        <div x-text="day" class="p-1.5 rounded-full cursor-pointer" 
                            :class="{
                                'bg-green-500 text-white font-bold': isToday(day), 
                                'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700': !isToday(day)
                            }">
                        </div>
                    </template>
                </div>
            </div>
        </aside>
    </div>
    
<!--script-->
   <script>
    function calendar() {
        return {
            // Data dan State
            date: new Date(),
            month: null,
            year: null,
            daysInMonth: [],
            blankDays: [],
            
            // Opsi untuk Tampilan
            dayNames: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            monthOptions: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            yearOptions: ['2020', '2021', '2022', '2023', '2024', '2025','2026', '2027', '2028', '2029', '2030',],

            // Fungsi Inisialisasi
            init() {
                this.month = this.date.getMonth();
                this.year = this.date.getFullYear();
                
                // Membuat opsi tahun (10 tahun ke belakang dan ke depan)
                for (let i = this.year - 10; i <= this.year + 10; i++) {
                    this.yearOptions.push(i);
                }

                this.getCalendarDetails();

                // Awasi perubahan pada 'month' dan 'year', lalu update kalender
                this.$watch('month', () => this.getCalendarDetails());
                this.$watch('year', () => this.getCalendarDetails());
            },

            // Fungsi Utama untuk Generate Kalender
            getCalendarDetails() {
                const firstDay = new Date(this.year, this.month, 1);
                const lastDay = new Date(this.year, this.month + 1, 0);

                // Hitung kotak kosong di awal bulan
                this.blankDays = Array(firstDay.getDay()).fill(null);

                // Isi array tanggal dalam sebulan
                this.daysInMonth = Array.from({ length: lastDay.getDate() }, (_, i) => i + 1);
            },

            // Fungsi untuk Cek Hari Ini
            isToday(day) {
                const today = new Date();
                return day === today.getDate() && this.month === today.getMonth() && this.year === today.getFullYear();
            },

            // Fungsi untuk Ganti Bulan
            changeMonth(direction) {
                let newDate = new Date(this.year, this.month);
                newDate.setMonth(this.month + direction);
                this.month = newDate.getMonth();
                this.year = newDate.getFullYear();
            }
        }
    }
</script>
    
    @stack('scripts')
</body>
</html>