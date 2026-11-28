<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

    {{-- Assets: use compiled manifest in production to avoid localhost:5173 dev-server issue on Vercel --}}
    @if(app()->environment('production') || isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL']))
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFile  = $manifest['resources/css/app.css']['file'] ?? 'assets/app.css';
            $jsFile   = $manifest['resources/js/app.js']['file']  ?? 'assets/app.js';
        @endphp
        <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
        <script type="module" src="{{ asset('build/' . $jsFile) }}"></script>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* ── Design Tokens: Light Mode ─────────────────────── */
        :root {
            --bg-base:        #f1f5f9;   /* slate-100 */
            --bg-surface:     #ffffff;
            --bg-sidebar:     #ffffff;
            --bg-header:      #ffffff;
            --bg-hover:       #f1f5f9;   /* slate-100 */
            --bg-active:      #22c55e;   /* green-500 */

            --text-primary:   #0f172a;   /* slate-900 */
            --text-secondary: #64748b;   /* slate-500 */
            --text-muted:     #94a3b8;   /* slate-400 */
            --text-active:    #ffffff;

            --border-color:   #e2e8f0;   /* slate-200 */
            --shadow:         0 1px 3px rgba(0,0,0,.08);
            --ring-color:     #22c55e;
        }

        /* ── Design Tokens: Dark Mode ──────────────────────── */
        html.dark {
            --bg-base:        #0f172a;   /* slate-900 */
            --bg-surface:     #1e293b;   /* slate-800 */
            --bg-sidebar:     #1e293b;
            --bg-header:      #1e293b;
            --bg-hover:       #334155;   /* slate-700 */
            --bg-active:      #16a34a;   /* green-600 */

            --text-primary:   #f1f5f9;   /* slate-100 */
            --text-secondary: #94a3b8;   /* slate-400 */
            --text-muted:     #64748b;   /* slate-500 */
            --text-active:    #ffffff;

            --border-color:   #334155;   /* slate-700 */
            --shadow:         0 1px 3px rgba(0,0,0,.4);
            --ring-color:     #16a34a;
        }

        /* ── Base ──────────────────────────────────────────── */
        * { box-sizing: border-box; }

        body {
            background-color: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            transition: background-color .25s ease, color .25s ease;
        }

        /* ── Sidebar ───────────────────────────────────────── */
        .sidebar {
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            transition: transform .3s ease-in-out, background-color .25s ease;
        }

        .sidebar-brand {
            color: var(--text-primary);
            font-size: 1.125rem;
            font-weight: 700;
            line-height: 1.4;
        }

        /* Nav links */
        .nav-link {
            display: flex;
            align-items: center;
            padding: .75rem 1rem;
            border-radius: .75rem;
            font-weight: 600;
            font-size: .875rem;
            color: var(--text-secondary);
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }
        .nav-link:hover {
            background-color: var(--bg-hover);
            color: var(--text-primary);
        }
        .nav-link.active {
            background-color: var(--bg-active);
            color: var(--text-active);
            box-shadow: 0 4px 14px rgba(34,197,94,.35);
        }
        .nav-link svg { width: 1.25rem; height: 1.25rem; flex-shrink: 0; }
        .nav-link span { margin-left: .75rem; }

        /* ── App Header ────────────────────────────────────── */
        .app-header {
            background-color: var(--bg-header);
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            transition: background-color .25s ease;
        }

        /* ── Surface cards ─────────────────────────────────── */
        .surface {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: .75rem;
            box-shadow: var(--shadow);
            color: var(--text-primary);
        }

        /* ── Headings / labels inside pages ────────────────── */
        h1, h2, h3, h4, h5, h6 { color: var(--text-primary); }
        p, li, td, th, label    { color: var(--text-primary); }
        .text-muted              { color: var(--text-muted) !important; }
        .text-secondary          { color: var(--text-secondary) !important; }

        /* ── Inputs ────────────────────────────────────────── */
        input, select, textarea {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        input::placeholder, textarea::placeholder { color: var(--text-muted); }

        /* ── Tables ────────────────────────────────────────── */
        table { width: 100%; border-collapse: collapse; }
        thead tr { background-color: var(--bg-hover); }
        thead th { color: var(--text-secondary); font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; padding: .75rem 1rem; }
        tbody tr { border-top: 1px solid var(--border-color); transition: background-color .1s; }
        tbody tr:hover { background-color: var(--bg-hover); }
        tbody td { padding: .875rem 1rem; color: var(--text-primary); font-size: .875rem; }

        /* ── Scrollbar (webkit) ────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }

        /* ── Avatar initial ────────────────────────────────── */
        .avatar-initial {
            background-color: #d1fae5;
            color: #065f46;
            width: 2.5rem; height: 2.5rem;
            border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1rem; flex-shrink: 0;
        }
        html.dark .avatar-initial {
            background-color: #064e3b;
            color: #6ee7b7;
        }

        /* ── Theme toggle button ───────────────────────────── */
        .btn-icon {
            padding: .5rem;
            border-radius: 9999px;
            color: var(--text-secondary);
            background: transparent;
            border: none; cursor: pointer;
            transition: background-color .15s ease, color .15s ease;
        }
        .btn-icon:hover {
            background-color: var(--bg-hover);
            color: var(--text-primary);
        }

        /* ── Smooth transitions for all token-based elements ─ */
        .sidebar, .app-header, .surface,
        input, select, textarea,
        table, tbody tr { transition-duration: .25s; transition-timing-function: ease; }
    </style>

    {{-- Inline theme init: run BEFORE paint to prevent flash --}}
    <script>
        (function() {
            var stored = localStorage.getItem('theme');
            var server = '{{ Auth::user()?->settings["theme"] ?? "light" }}';
            var theme  = stored || server;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="antialiased h-full">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen" style="background-color:var(--bg-base)">

        {{-- ═══════════════════ SIDEBAR ═══════════════════════ --}}
        @auth
        <aside
            @mouseleave="sidebarOpen = false"
            class="sidebar fixed inset-y-0 left-0 z-40 w-64 flex-shrink-0 flex flex-col p-4 transform lg:relative lg:translate-x-0"
            :class="{'translate-x-0 shadow-2xl': sidebarOpen, '-translate-x-full': !sidebarOpen}"
        >
            {{-- Brand --}}
            <div class="px-2 py-2 mb-6">
                <p class="sidebar-brand leading-tight">
                    {{ Auth::user()?->settings['company_name'] ?? 'PT. DIGI TEKNO INDONESIA' }}
                </p>
                <p class="text-xs mt-1" style="color:var(--text-muted)">Sistem Absensi</p>
            </div>

            {{-- Nav --}}
            <nav class="flex-grow space-y-1">

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('karyawan.index') }}"
                   class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm6-11a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Karyawan</span>
                </a>

                <a href="{{ route('rekap.absensi') }}"
                   class="nav-link {{ request()->routeIs('rekap.absensi') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Rekap Absensi</span>
                </a>

                <a href="{{ route('kehadiran.scan.show') }}"
                   class="nav-link {{ request()->routeIs('kehadiran.scan.show') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Scan Kehadiran</span>
                </a>

                <a href="{{ route('keterangan.kehadiran') }}"
                   class="nav-link {{ request()->routeIs('keterangan.kehadiran') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Keterangan Kehadiran</span>
                </a>

                @if(Auth::user()?->isAdmin())
                <a href="{{ route('settings.index') }}"
                   class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Setting</span>
                </a>
                @endif

            </nav>

            {{-- Logout --}}
            <div class="mt-auto pt-4" style="border-top:1px solid var(--border-color)">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="nav-link">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Log out</span>
                    </a>
                </form>
            </div>
        </aside>
        @endauth

        {{-- ═══════════════════ MAIN AREA ══════════════════════ --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Top Header --}}
            <header class="app-header flex-shrink-0 flex items-center justify-between px-4 sm:px-6 py-3">
                <div class="flex items-center gap-3">
                    @auth
                    {{-- Mobile hamburger --}}
                    <button
                        @mouseenter="sidebarOpen = true"
                        @click.stop="sidebarOpen = !sidebarOpen"
                        class="btn-icon lg:hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    @endauth

                    @if (isset($header))
                        <div style="color:var(--text-primary); font-weight:600; font-size:1.125rem;">
                            {{ $header }}
                        </div>
                    @endif
                </div>

                @auth
                <div class="flex items-center gap-3">

                    {{-- Dark mode toggle --}}
                    <button id="theme-toggle" class="btn-icon" title="Toggle tema">
                        {{-- Sun icon (show in dark) --}}
                        <svg id="icon-sun" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 7a5 5 0 100 10A5 5 0 0012 7z"/>
                        </svg>
                        {{-- Moon icon (show in light) --}}
                        <svg id="icon-moon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>

                    {{-- User profile --}}
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3" style="text-decoration:none">
                        <div class="text-right hidden sm:block">
                            <p class="font-semibold text-sm" style="color:var(--text-primary)">{{ Auth::user()->name }}</p>
                            <p class="text-xs" style="color:var(--text-muted)">{{ Auth::user()->role ?? 'User' }}</p>
                        </div>

                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                                 alt="Foto Profil"
                                 class="w-9 h-9 rounded-full object-cover"
                                 style="border:2px solid var(--border-color)">
                        @else
                            <div class="avatar-initial">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </a>
                </div>
                @else
                <a href="{{ route('login') }}"
                   class="text-sm font-semibold"
                   style="color:var(--text-secondary); text-decoration:none">
                    Log in
                </a>
                @endauth
            </header>

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl border border-red-200 dark:border-red-900/60 bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-300 flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

    </div>{{-- /flex wrapper --}}

    {{-- Theme toggle script --}}
    <script>
        (function () {
            var btn  = document.getElementById('theme-toggle');
            var sun  = document.getElementById('icon-sun');
            var moon = document.getElementById('icon-moon');
            var html = document.documentElement;

            function applyIcons() {
                if (html.classList.contains('dark')) {
                    sun.classList.remove('hidden');
                    moon.classList.add('hidden');
                } else {
                    sun.classList.add('hidden');
                    moon.classList.remove('hidden');
                }
            }

            applyIcons();

            if (btn) {
                btn.addEventListener('click', function () {
                    if (html.classList.contains('dark')) {
                        html.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        html.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    applyIcons();
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
