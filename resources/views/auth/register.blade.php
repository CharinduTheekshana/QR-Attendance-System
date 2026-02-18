<x-guest-layout>
    <div class="space-y-8">
        <div class="space-y-2 text-center">
            <h2 class="text-2xl font-semibold text-white">Create your account</h2>
            <p class="text-sm text-slate-400">Register to start managing lecture schedules and QR-based attendance.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <x-input-label for="name" :value="__('Full name')" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>

            <div class="flex flex-col gap-4">
                <x-primary-button class="w-full justify-center">
                    {{ __('Register') }}
                </x-primary-button>

                <p class="text-center text-sm text-slate-400">
                    {{ __('Already registered?') }}
                    <a href="{{ route('login') }}" class="font-medium text-emerald-300 transition hover:text-emerald-200">{{ __('Sign in') }}</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
