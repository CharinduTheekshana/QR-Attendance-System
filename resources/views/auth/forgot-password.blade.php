<x-guest-layout>
    <div class="space-y-8">
        <div class="space-y-2 text-center">
            <h2 class="text-2xl font-semibold text-white">Reset your password</h2>
            <p class="text-sm text-slate-400">{{ __('Forgot your password? No problem. Enter your email and we will send a reset link.') }}</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <x-primary-button class="w-full justify-center">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
