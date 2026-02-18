<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ __('Edit Lecture') }}</h2>
                <p class="text-sm text-white/70">{{ __('Fine tune timings or rename the session without losing attendance data.') }}</p>
            </div>
            <a href="{{ route('lectures.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800/70 px-5 py-2 text-sm font-semibold text-white transition duration-150 hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                {{ __('Back to list') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                <div class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="border-b border-white/10 px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-white/50">{{ __('Lecture details') }}</p>
                        <h3 class="mt-1 text-lg font-semibold text-white">{{ __('Update schedule') }}</h3>
                    </div>

                    <form method="POST" action="{{ route('lectures.update', $lecture) }}" class="space-y-6 px-6 py-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" value="{{ __('Title') }}" class="text-white/80" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-cyan-400 focus:ring-cyan-400" value="{{ old('title', $lecture->title) }}" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date" value="{{ __('Date') }}" class="text-white/80" />
                            <x-text-input id="date" name="date" type="date" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-cyan-400 focus:ring-cyan-400" value="{{ old('date', $lecture->date->format('Y-m-d')) }}" required />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <x-input-label for="start_time" value="{{ __('Start Time') }}" class="text-white/80" />
                                <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-cyan-400 focus:ring-cyan-400" value="{{ old('start_time', $lecture->start_time) }}" required />
                                <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="end_time" value="{{ __('End Time') }}" class="text-white/80" />
                                <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-cyan-400 focus:ring-cyan-400" value="{{ old('end_time', $lecture->end_time) }}" required />
                                <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('lectures.index') }}" class="inline-flex items-center justify-center rounded-full bg-white/10 px-5 py-2 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60">{{ __('Cancel') }}</a>
                            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-400/90 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-200/80">{{ __('Update Lecture') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
