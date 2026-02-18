<x-guest-layout>
    <div class="space-y-8">
        <div class="space-y-2 text-center">
            <h2 class="text-2xl font-semibold text-white">Confirm your password</h2>
            <p class="text-sm text-slate-400">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <x-primary-button class="w-full justify-center">
                {{ __('Confirm') }}
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
