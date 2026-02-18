<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lecture QR Code') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $lecture->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $lecture->date->format('Y-m-d') }} • {{ $lecture->start_time }} - {{ $lecture->end_time }}</p>
                    </div>

                    <div class="flex justify-center">
                        <div class="p-4 bg-gray-100 rounded-lg shadow" id="qr-box">
                            {!! $qrSvg !!}
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('lectures.qr.download', $lecture) }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">{{ __('Download PNG') }}</a>
                        <a href="{{ route('lectures.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">{{ __('Back to Lectures') }}</a>
                    </div>

                    <div class="text-sm text-gray-500">
                        <p>{{ __('Signed URL:') }}</p>
                        <code class="break-all">{{ $signedUrl }}</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
