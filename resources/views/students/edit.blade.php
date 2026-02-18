<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ __('Edit Student') }}</h2>
                <p class="text-sm text-white/70">{{ __('Adjust student details while keeping records consistent.') }}</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-800/70 px-5 py-2 text-sm font-semibold text-white transition duration-150 hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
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
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-white/50">{{ __('Student details') }}</p>
                        <h3 class="mt-1 text-lg font-semibold text-white">{{ __('Update information') }}</h3>
                    </div>

                    <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-6 px-6 py-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="student_id" value="{{ __('Student ID') }}" class="text-white/80" />
                            <x-text-input id="student_id" name="student_id" type="text" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-emerald-400 focus:ring-emerald-400" value="{{ old('student_id', $student->student_id) }}" required autofocus />
                            <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="name" value="{{ __('Name') }}" class="text-white/80" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-emerald-400 focus:ring-emerald-400" value="{{ old('name', $student->name) }}" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" value="{{ __('Email') }}" class="text-white/80" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-emerald-400 focus:ring-emerald-400" value="{{ old('email', $student->email) }}" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="nic" value="{{ __('NIC') }}" class="text-white/80" />
                            <x-text-input id="nic" name="nic" type="text" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-emerald-400 focus:ring-emerald-400" value="{{ old('nic', $student->nic) }}" required />
                            <x-input-error :messages="$errors->get('nic')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="course" value="{{ __('Course') }}" class="text-white/80" />
                            <x-text-input id="course" name="course" type="text" class="mt-1 block w-full rounded-xl border-white/10 bg-white/5 text-white placeholder-white/40 focus:border-emerald-400 focus:ring-emerald-400" value="{{ old('course', $student->course) }}" required />
                            <x-input-error :messages="$errors->get('course')" class="mt-2" />
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-full bg-white/10 px-5 py-2 text-sm font-semibold text-white transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60">{{ __('Cancel') }}</a>
                            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-emerald-400/90 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-200/80">{{ __('Update Student') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
