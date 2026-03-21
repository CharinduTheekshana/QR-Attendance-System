<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">{{ __('Scan Lecture QR') }}</h2>
                <p class="text-sm text-white/70">{{ __('Allow camera access and hold the QR code steady inside the square.') }}</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-medium uppercase tracking-[0.18em] text-white/70">
                {{ __('Live capture') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-3xl bg-slate-900/70 shadow-2xl ring-1 ring-white/10 backdrop-blur-sm">
                <div class="grid gap-8 p-6 sm:p-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:items-center">
                    <div class="space-y-6 text-slate-100">
                        <div>
                            <p class="text-sm uppercase tracking-[0.25em] text-white/50">{{ __('How it works') }}</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">{{ __('Scan quickly to record your attendance') }}</h3>
                        </div>

                        <ul class="space-y-4 text-sm text-white/80">
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-white/10 text-white">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25h1.5a2.25 2.25 0 012.25 2.25v1.5m0 6v1.5a2.25 2.25 0 01-2.25 2.25h-1.5m-6 0h-1.5a2.25 2.25 0 01-2.25-2.25v-1.5m0-6v-1.5a2.25 2.25 0 012.25-2.25h1.5m-.75 6h.008v.008H9v-.008zM15 12h.008v.008H15V12z" />
                                    </svg>
                                </span>
                                <span>{{ __('Position your device so the full QR is visible inside the highlighted square.') }}</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-white/10 text-white">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.25-7.5h-3.75a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0V3a.75.75 0 00-.75-.75zM5.25 3H9a.75.75 0 010 1.5H6.75v2.25a.75.75 0 01-1.5 0V3.75A.75.75 0 015.25 3zm12 12H21a.75.75 0 010 1.5h-2.25v2.25a.75.75 0 01-1.5 0V15a.75.75 0 01.75-.75zM3 15h3.75a.75.75 0 010 1.5H4.5v2.25a.75.75 0 01-1.5 0V15.75A.75.75 0 013 15z" />
                                    </svg>
                                </span>
                                <span>{{ __('Wait for the success banner before moving away—the system retries automatically if needed.') }}</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-white/10 text-white">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span>{{ __('If the QR expires, your lecturer will display a new one—stay close to capture it in time.') }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="flex flex-col items-center gap-5">
                        <div class="w-full max-w-sm rounded-3xl border border-white/10 bg-slate-950/40 p-5 shadow-inner relative">
                            <button 
                                id="camera-toggle" 
                                type="button"
                                title="Switch Camera"
                                class="absolute right-8 top-8 z-10 inline-flex items-center justify-center rounded-full bg-white/10 p-2.5 text-white transition-all hover:bg-white/20 active:scale-95"
                                aria-label="Switch camera">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9V7.5a1.5 1.5 0 011.5-1.5h4a1.5 1.5 0 011.5 1.5V9M3 11.5a1.5 1.5 0 011.5-1.5h15a1.5 1.5 0 011.5 1.5v6a1.5 1.5 0 01-1.5 1.5h-15a1.5 1.5 0 01-1.5-1.5v-6z" />
                                </svg>
                            </button>
                            <div id="reader" class="aspect-square w-full rounded-2xl bg-slate-900/80"></div>
                        </div>
                        <div id="scan-result" class="w-full max-w-sm text-sm"></div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
        <script>
            const resultBox = document.getElementById('scan-result');
            const cameraToggleBtn = document.getElementById('camera-toggle');
            const qrScanner = new Html5Qrcode('reader');
            const fetchUrl = "{{ route('attendance.confirm', absolute: false) }}";
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
            
            let currentCameraIndex = 0;
            let availableCameras = [];
            let isScanning = false;
            let hasSubmittedQR = false;
            
            const messages = {
                noCamera: "{{ __('No camera found.') }}",
                permissionDenied: "{{ __('Camera permission denied.') }}",
                processing: "{{ __('Processing attendance...') }}",
                failure: "{{ __('Could not record attendance. Try again.') }}",
                success: "{{ __('Attendance recorded successfully!') }}",
                switchingCamera: "{{ __('Switching camera...') }}",
            };

            const renderMessage = (variant, text) => {
                const palette = {
                    success: 'border border-emerald-400/40 bg-emerald-400/15 text-emerald-100',
                    error: 'border border-red-400/40 bg-red-500/15 text-red-100',
                    info: 'border border-blue-400/40 bg-blue-400/15 text-blue-100',
                };

                return `<div class="mt-2 rounded-2xl px-4 py-3 font-medium shadow-lg backdrop-blur-sm ${palette[variant]}">${text}</div>`;
            };

            function switchCamera() {
                if (!availableCameras.length) {
                    resultBox.innerHTML = renderMessage('error', messages.noCamera);
                    return;
                }

                currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
                resultBox.innerHTML = renderMessage('info', messages.switchingCamera);
                qrScanner.stop().then(() => {
                    setTimeout(startScanner, 500);
                }).catch(() => {
                    startScanner();
                });
            }

            function startScanner() {
                if (!availableCameras.length) {
                    resultBox.innerHTML = renderMessage('error', messages.noCamera);
                    return;
                }

                const cameraId = availableCameras[currentCameraIndex].id;
                
                qrScanner.start(cameraId, { fps: 15, qrbox: 250 }, onScanSuccess, () => {})
                    .then(() => {
                        isScanning = true;
                        resultBox.innerHTML = '';
                    })
                    .catch(() => {
                        resultBox.innerHTML = renderMessage('error', messages.permissionDenied);
                    });
            }

            function restartScanner() {
                hasSubmittedQR = false;
                Html5Qrcode.getCameras()
                    .then(devices => {
                        if (!devices.length) {
                            resultBox.innerHTML = renderMessage('error', messages.noCamera);
                            return;
                        }

                        availableCameras = devices;
                        
                        // Update toggle button visibility
                        cameraToggleBtn.style.display = availableCameras.length > 1 ? 'flex' : 'none';
                        
                        startScanner();
                    })
                    .catch(() => {
                        resultBox.innerHTML = renderMessage('error', messages.permissionDenied);
                    });
            }

            function onScanSuccess(decodedText) {
                // Prevent duplicate submissions
                if (hasSubmittedQR) return;
                
                hasSubmittedQR = true;
                isScanning = false;
                
                if (qrScanner) {
                    qrScanner.pause(true);
                }

                resultBox.innerHTML = renderMessage('info', messages.processing);

                fetch(fetchUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ payload: decodedText.trim() }),
                })
                    .then(async response => {
                        const text = await response.text();
                        let data = { message: messages.failure, success: false };

                        try {
                            data = JSON.parse(text);
                        } catch (_) {
                            if (response.status === 419) {
                                data = {
                                    message: 'Session expired. Refresh the page and scan again.',
                                    success: false,
                                };
                            }
                        }

                        if (response.ok && data.success !== false) {
                            resultBox.innerHTML = renderMessage('success', data.message || messages.success);
                            
                            // Wait longer on success before restarting
                            setTimeout(() => {
                                hasSubmittedQR = false;
                                startScanner();
                            }, 8000);
                        } else {
                            throw new Error(data.message || messages.failure);
                        }
                    })
                    .catch(error => {
                        resultBox.innerHTML = renderMessage('error', error.message || messages.failure);
                        
                        // Retry faster on failure
                        setTimeout(() => {
                            hasSubmittedQR = false;
                            startScanner();
                        }, 4000);
                    });
            }

            // Event listeners
            cameraToggleBtn.addEventListener('click', switchCamera);

            // Initialize
            restartScanner();
        </script>
    @endpush
</x-app-layout>
