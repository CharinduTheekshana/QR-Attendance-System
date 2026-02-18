@php
    $isDashboard = request()->routeIs(['dashboard', 'students.*', 'lecturers.*', 'lectures.*', 'profile.*', 'attendance.*']);
    $navClasses = $isDashboard
        ? 'bg-slate-900/80 border-b border-white/10 backdrop-blur-sm shadow-lg'
        : 'bg-white border-b border-gray-100';
    $logoColor = $isDashboard ? 'text-white' : 'text-gray-800';
    $triggerClasses = $isDashboard
        ? 'inline-flex items-center px-3 py-2 border border-white/10 text-sm leading-4 font-medium rounded-full text-slate-200 bg-transparent hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/40 transition ease-in-out duration-150'
        : 'inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150';
    $mobileWrapperClasses = $isDashboard
        ? 'hidden sm:hidden bg-slate-900/80 border-t border-white/10'
        : 'hidden sm:hidden';
    $mobileNameClass = $isDashboard ? 'text-white' : 'text-gray-800';
    $mobileEmailClass = $isDashboard ? 'text-slate-300' : 'text-gray-500';
@endphp

<nav x-data="{ open: false }" class="{{ $navClasses }}">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current {{ $logoColor }}" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">
                            {{ __('Students') }}
                        </x-nav-link>
                        <x-nav-link :href="route('lecturers.index')" :active="request()->routeIs('lecturers.*')">
                            {{ __('Lecturers') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role === \App\Models\User::ROLE_LECTURER)
                        <x-nav-link :href="route('lectures.index')" :active="request()->routeIs('lectures.*')">
                            {{ __('Lectures') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->role === \App\Models\User::ROLE_STUDENT)
                        <x-nav-link :href="route('attendance.scan')" :active="request()->routeIs('attendance.*')">
                            {{ __('Scan QR') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="{{ $triggerClasses }}">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                            {{ __('Account') }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile settings') }}
                        </x-dropdown-link>

                        <div class="border-t border-white/10 px-4 py-4">
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf

                                <button type="submit" class="group inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-emerald-500 via-emerald-400 to-cyan-400 px-3 py-2 text-sm font-semibold text-slate-950 transition hover:from-emerald-400 hover:to-cyan-300">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h9m0 0l-3-3m3 3l-3 3" />
                                    </svg>
                                    {{ __('Log out') }}
                                </button>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="{{ $mobileWrapperClasses }}">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                <x-responsive-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">
                    {{ __('Students') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('lecturers.index')" :active="request()->routeIs('lecturers.*')">
                    {{ __('Lecturers') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->role === \App\Models\User::ROLE_LECTURER)
                <x-responsive-nav-link :href="route('lectures.index')" :active="request()->routeIs('lectures.*')">
                    {{ __('Lectures') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->role === \App\Models\User::ROLE_STUDENT)
                <x-responsive-nav-link :href="route('attendance.scan')" :active="request()->routeIs('attendance.*')">
                    {{ __('Scan QR') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base {{ $mobileNameClass }}">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm {{ $mobileEmailClass }}">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
