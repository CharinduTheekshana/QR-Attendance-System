<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Attendance System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" />
        @endif
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100">
        <div class="relative flex min-h-screen flex-col overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.18),transparent_55%),radial-gradient(circle_at_bottom_right,rgba(8,145,178,0.18),transparent_60%)]"></div>

            <main class="relative flex flex-1 items-center justify-center px-6 py-16">
                <div class="w-full max-w-2xl rounded-3xl border border-white/10 bg-white/5 p-10 text-center shadow-2xl shadow-emerald-500/20 backdrop-blur">
                    <h1 class="text-3xl font-semibold text-white sm:text-4xl">
                        Student attendance system
                    </h1>
                    <p class="mt-3 text-sm text-slate-300">
                        Sign in your account to continue.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        @auth
                            @php
                                $user = auth()->user();
                                $homeRoute = match ($user->role) {
                                    \App\Models\User::ROLE_ADMIN => route('students.index'),
                                    \App\Models\User::ROLE_LECTURER => route('lectures.index'),
                                    default => route('dashboard'),
                                };
                            @endphp
                            <a href="{{ $homeRoute }}" class="inline-flex items-center rounded-full bg-gradient-to-r from-emerald-500 via-emerald-400 to-cyan-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:from-emerald-400 hover:to-cyan-300">
                                Go to dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-gradient-to-r from-emerald-500 via-emerald-400 to-cyan-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:from-emerald-400 hover:to-cyan-300">
                                Log in
                            </a>
                        @endauth
                    </div>
                </div>
            </main>

            <footer class="relative border-t border-white/10 bg-slate-950/80 backdrop-blur">
                <div class="mx-auto flex w-full max-w-5xl flex-col gap-3 px-6 py-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                    <!-- <p>&copy; {{ now()->year }} {{ config('app.name', 'Attendance') }}. All rights reserved.</p> -->
                    <!-- <div class="flex flex-wrap items-center gap-3">
                        <span>Laravel Breeze</span>
                        <span class="hidden h-1.5 w-1.5 rounded-full bg-emerald-400 sm:block"></span>
                        <span>Dark theme</span>
                    </div> -->
                </div>
            </footer>
        </div>
    </body>
</html>
