<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ __('Lectures') }}</h2>
                <p class="text-sm text-white/70">{{ __('Plan sessions and keep QR attendance windows ready for class.') }}</p>
            </div>
            <a href="{{ route('lectures.create') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-400/90 px-5 py-2 text-sm font-semibold text-slate-950 transition duration-150 hover:bg-emerald-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-200/80">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('Create Lecture') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                @if (session('status'))
                    <div class="rounded-2xl border border-emerald-400/40 bg-emerald-400/15 px-4 py-3 text-sm text-emerald-100 shadow-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="border-b border-white/10 px-6 py-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-white/50">{{ __('Lecture schedule') }}</p>
                                <h3 class="text-lg font-semibold text-white">{{ __('Upcoming and past sessions') }}</h3>
                            </div>
                            @php($totalLectures = $lectures->total())
                            <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/70">
                                {{ $totalLectures > 0 ? $totalLectures . ' ' . \Illuminate\Support\Str::plural(__('Lecture'), $totalLectures) : __('No lectures yet') }}
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10 text-left text-sm text-slate-100">
                            <thead class="bg-white/5 text-xs font-semibold uppercase tracking-wider text-white/60">
                                <tr>
                                    <th scope="col" class="px-6 py-3">{{ __('Title') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Time') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse ($lectures as $lecture)
                                    <tr class="transition duration-150 hover:bg-white/5">
                                        <td class="px-6 py-4 align-top text-sm font-medium text-white">{{ $lecture->title }}</td>
                                        <td class="px-6 py-4 align-top text-sm text-slate-200">{{ $lecture->date->format('Y-m-d') }}</td>
                                        <td class="px-6 py-4 align-top text-sm text-slate-300">{{ $lecture->start_time }} – {{ $lecture->end_time }}</td>
                                        <td class="px-6 py-4 align-top text-right text-sm space-y-2 sm:space-y-0 sm:space-x-2 sm:[&>*]:inline-flex sm:[&>*]:items-center">
                                            <a href="{{ route('lectures.qr', $lecture) }}" class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-emerald-200 transition hover:text-emerald-100">
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5h3v3h-3v-3zm12 0h3v3h-3v-3zm-12 12h3v3h-3v-3zm12 0h3v3h-3v-3zM9 4.5h6v3H9v-3zm0 12h6v3H9v-3zm-4.5-6h3v3h-3v-3zm12 0h3v3h-3v-3z" />
                                                </svg>
                                                {{ __('QR Code') }}
                                            </a>
                                            <a href="{{ route('lectures.edit', $lecture) }}" class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-emerald-200 transition hover:text-emerald-100">
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687 1.686m0 0L8.999 15.723l-2.808.701.702-2.808 9.551-9.551zm0 0L14.75 2.375m-8.1 13.338h5.25" />
                                                </svg>
                                                {{ __('Edit') }}
                                            </a>
                                            <form method="POST" action="{{ route('lectures.destroy', $lecture) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-red-300 transition hover:text-red-200" data-confirm-message="{{ __('Delete this lecture?') }}" onclick="return confirm(this.dataset.confirmMessage)">
                                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-sm font-medium text-white/60">{{ __('No lectures scheduled yet.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 text-slate-300">
                        {{ $lectures->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
