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
    <body class="font-sans antialiased text-slate-100">
        <div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950">
            <div class="absolute -top-40 -left-24 h-80 w-80 rounded-full bg-emerald-500/25 blur-[140px]"></div>
            <div class="absolute bottom-[-6rem] right-[-4rem] h-[26rem] w-[26rem] rounded-full bg-cyan-500/20 blur-[160px]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(148,163,184,0.08),_transparent_55%)]"></div>

            <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-6 py-16">
                <div class="w-full max-w-md space-y-8">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <!-- <div class="space-y-2">
                            <h1 class="text-2xl font-semibold text-white">Smart Attendance Portal</h1>
                            <p class="text-sm text-slate-400">Access your dashboard to manage lectures, scan QR codes, and follow attendance insights in real time.</p>
                        </div> -->
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-8 shadow-xl shadow-emerald-500/10 backdrop-blur">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
