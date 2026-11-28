<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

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

        <style>
            .bg-auth-image {
                background-image: url('{{ $backgroundUrl }}');
                background-size: cover;
                background-position: center;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="bg-auth-image min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative">
            <div class="absolute inset-0 bg-black opacity-40"></div>
            <div class="relative z-10 w-full sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>