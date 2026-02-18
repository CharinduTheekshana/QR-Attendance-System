<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @php
            $isDashboard = request()->routeIs(['dashboard', 'students.*', 'lecturers.*', 'lectures.*', 'profile.*', 'attendance.*']);
            $backgroundClass = $isDashboard
                ? 'bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950'
                : 'bg-gray-100';
        @endphp

        @php
            $headerClass = $isDashboard ? 'bg-transparent' : 'bg-white shadow';
            $headerPadding = $isDashboard ? 'py-4' : 'py-6';
        @endphp

        <div class="min-h-screen {{ $backgroundClass }}">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="{{ $headerClass }}">
                    <div class="max-w-7xl mx-auto {{ $headerPadding }} px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
