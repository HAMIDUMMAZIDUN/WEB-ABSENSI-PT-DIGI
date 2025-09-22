<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PT.DIGI TEKNO INDONESIA') }}</title>

    <!-- Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Menambahkan transisi yang mulus untuk sidebar */
        .sidebar { transition: transform 0.3s ease-in-out; }
    </style>

    <script>
        // Konfigurasi Tailwind & Dark Mode
        tailwind.config = {
            darkMode: 'class', 
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                },
            },
        };

        ;(function() {
            // Kode ini sudah aman karena menggunakan null-safe operator (?->)
            const theme = localStorage.getItem('theme') || '{{ Auth::user()?->settings['theme'] ?? 'light' }}';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="font-sans antialiased h-full">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200">

        <!-- Sidebar -->
        <!-- Sidebar hanya ditampilkan jika pengguna login -->
        @auth
        <aside 
            @mouseleave="sidebarOpen = false"
            class="sidebar fixed inset-y-0 left-0 z-40 w-64 flex-shrink-0 flex flex-col bg-white dark:bg-gray-800 p-4 transform lg:relative lg:translate-x-0"
            :class="{'translate-x-0 shadow-lg': sidebarOpen, '-translate-x-full': !sidebarOpen}"
        >
            <div class="px-4 py-2 mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">PT.DIGI TEKNO INDONESIA</h1>
            </div>
            <nav class="flex-grow space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="ml-3 font-semibold">Dashboard</span>
                </a>
                <a href="{{ route('karyawan.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('karyawan.*') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm6-11a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="ml-3 font-semibold">Karyawan</span>
                </a>
                <a href="{{ route('rekap.absensi') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('rekap.absensi') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="ml-3 font-semibold">Rekap Absensi</span>
                </a>
                <a href="{{ route('kehadiran.scan.show') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('kehadiran.scan.show') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="ml-3 font-semibold">Scan Kehadiran</span>
                </a>
                <a href="{{ route('keterangan.kehadiran') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('keterangan.kehadiran') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="ml-3 font-semibold">Keterangan Kehadiran</span>
                </a>
                <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 rounded-xl {{ request()->routeIs('settings.index') ? 'bg-green-500 text-white shadow-lg' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="ml-3 font-semibold">Setting</span>
                </a>
            </nav>
            <div class="mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center w-full px-4 py-3 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="ml-3 font-semibold">Log out</span>
                    </a>
                </form>
            </div>
        </aside>
        @endauth

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="flex-shrink-0 flex items-center justify-between p-4 sm:p-6 border-b dark:border-gray-700">
                <div class="flex items-center gap-4">
                    <!-- Hamburger Button -->
                    @auth
                    <button 
                        @mouseenter="sidebarOpen = true"
                        @click.stop="sidebarOpen = !sidebarOpen"
                        class="p-2 rounded-md text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 lg:hidden"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    @endauth
                    <!-- Header Slot for Page Titles -->
                    @if (isset($header))
                        {{ $header }}
                    @endif
                </div>
                
                <!-- Right-side header (Profile, Notif, etc.) -->
                @auth
                <div class="flex items-center space-x-4">
                    <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->role ?? 'User' }}</p>
                        </div>
                        
                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-emerald-200 flex items-center justify-center flex-shrink-0">
                                <span class="font-bold text-lg text-emerald-700">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </a>
                </div>
                @else
                <!-- Tombol untuk Pengunjung (Guest) -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Log in</a>
                </div>
                @endauth
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-10 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>

