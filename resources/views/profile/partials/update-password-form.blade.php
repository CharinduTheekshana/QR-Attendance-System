<section class="space-y-6 text-slate-100">
    <header class="space-y-2">
        <h2 class="text-xl font-semibold text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="text-sm text-white/65">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-white/80" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full border-white/10 bg-slate-950/40 text-white placeholder-slate-400 focus:border-emerald-400 focus:ring-emerald-400" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-white/80" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full border-white/10 bg-slate-950/40 text-white placeholder-slate-400 focus:border-emerald-400 focus:ring-emerald-400" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="text-white/80" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full border-white/10 bg-slate-950/40 text-white placeholder-slate-400 focus:border-emerald-400 focus:ring-emerald-400" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-400/90 px-5 py-2 text-sm font-semibold text-slate-950 transition duration-150 hover:bg-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-white/60"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
