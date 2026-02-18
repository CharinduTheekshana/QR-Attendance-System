@php($user = Auth::user())

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ __('Profile') }}</h2>
                <p class="text-sm text-white/70">{{ __('Keep your account information current and secure.') }}</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-medium uppercase tracking-[0.18em] text-white/70">
                {{ $user->email }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                <section class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="px-6 py-6 sm:px-8">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </section>

                <section class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="px-6 py-6 sm:px-8">
                        @include('profile.partials.update-password-form')
                    </div>
                </section>

                <section class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="px-6 py-6 sm:px-8">
                        @include('profile.partials.delete-user-form')
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
