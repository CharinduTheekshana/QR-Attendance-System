<x-app-layout>
    

    @php
        $user = Auth::user();

        $roleMeta = match ($user->role) {
            \App\Models\User::ROLE_ADMIN => [
                'badge' => __('Administrator'),
                'description' => __('Coordinate students and lecturers while keeping attendance accurate.'),
                'chip' => 'bg-blue-400/15 text-blue-100 ring-blue-400/40',
                'tips' => [
                    __('Use the Students menu to add or edit student accounts.'),
                    __('Use the Lecturers menu to manage lecturer access.'),
                    __('Provide each student with their NIC password for first login.'),
                ],
            ],
            \App\Models\User::ROLE_LECTURER => [
                'badge' => __('Lecturer'),
                'description' => __('Prepare your sessions and collect attendance with a single QR code.'),
                'chip' => 'bg-emerald-400/15 text-emerald-100 ring-emerald-400/40',
                'tips' => [
                    __('Create a lecture, then open its QR page to display or download the code.'),
                    __('Ask students to scan the code during class to record attendance.'),
                ],
            ],
            default => [
                'badge' => __('Student'),
                'description' => __('Stay ready to scan when the lecture begins to secure your attendance.'),
                'chip' => 'bg-violet-400/15 text-violet-100 ring-violet-400/40',
                'tips' => [
                    __('Open the Scan QR page and allow camera access when in class.'),
                    __('You will see a confirmation message once your attendance is saved.'),
                ],
            ],
        };
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white shadow-xl">
                    <div class="grid gap-8 p-8 sm:p-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] lg:items-center">
                        <div class="space-y-4">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-white/80">
                                {{ __('Welcome back') }}
                            </span>
                            <h3 class="text-2xl font-semibold sm:text-3xl">{{ __('Good day, :name!', ['name' => $user->name]) }}</h3>
                            <p class="max-w-2xl text-sm text-white/80 sm:text-base">
                                {{ $roleMeta['description'] }}
                            </p>
                            <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-white/70">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M3 12h18M12 18h9" />
                                    </svg>
                                    {{ __('Streamlined workflows') }}
                                </span>
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" />
                                    </svg>
                                    {{ __('Time-bound QR security') }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-6 shadow-inner backdrop-blur">
                            <p class="text-sm uppercase tracking-wide text-white/70">
                                {{ __('Quick tips') }}
                            </p>
                            <ul class="mt-4 space-y-3 text-sm text-white/80">
                                @foreach ($roleMeta['tips'] as $tip)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/20">
                                            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>{{ $tip }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </section>

                <section>
                    <div class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                        <div class="border-b border-white/10 px-8 py-6">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] text-white/40">{{ __('Role overview') }}</p>
                                    <h4 class="text-lg font-semibold text-white">{{ $roleMeta['badge'] }}</h4>
                                </div>
                                <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-medium ring-1 {{ $roleMeta['chip'] }}">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75V9m0 6v2.25m0-12a.75.75 0 01.75.75v10.5a.75.75 0 01-1.5 0V7.5A.75.75 0 0112 6.75z" />
                                    </svg>
                                    {{ __('Ready to proceed') }}
                                </span>
                            </div>
                        </div>

                        <div class="grid gap-6 px-8 py-8 lg:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-6 text-slate-100">
                                <h5 class="text-base font-semibold text-white">{{ __("You're logged in!") }}</h5>
                                <p class="mt-2 text-sm text-slate-200/80">
                                    {{ __('Pick the next action below and keep the attendance workflow moving.') }}
                                </p>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-6 shadow-inner text-slate-100">
                                <h5 class="text-base font-semibold text-white">{{ __('Next steps') }}</h5>
                                <ul class="mt-3 space-y-2 text-sm text-slate-200/80">
                                    @if ($user->role === \App\Models\User::ROLE_ADMIN)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">1</span>
                                            <span>{{ __('Review student and lecturer lists to keep them up to date.') }}</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">2</span>
                                            <span>{{ __('Share onboarding details with newcomers so they can log in.') }}</span>
                                        </li>
                                    @elseif ($user->role === \App\Models\User::ROLE_LECTURER)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">1</span>
                                            <span>{{ __('Confirm upcoming lecture times before generating QR codes.') }}</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">2</span>
                                            <span>{{ __('Display the QR prominently so students can scan quickly.') }}</span>
                                        </li>
                                    @else
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">1</span>
                                            <span>{{ __('Arrive a few minutes early to ensure the QR is still active.') }}</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-white">2</span>
                                            <span>{{ __('Look for the confirmation banner after scanning to verify attendance.') }}</span>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
