<x-guest-layout>
	<div class="space-y-8">
		<div class="space-y-2 text-center">
			<h2 class="text-2xl font-semibold text-white">Create a new password</h2>
			<p class="text-sm text-slate-400">{{ __('Choose a strong password to secure your account.') }}</p>
		</div>

		<form method="POST" action="{{ route('password.store') }}" class="space-y-6">
			@csrf

			<input type="hidden" name="token" value="{{ $request->route('token') }}">

			<div class="space-y-2">
				<x-input-label for="email" :value="__('Email')" />
				<x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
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

			<x-primary-button class="w-full justify-center">
				{{ __('Reset Password') }}
			</x-primary-button>
		</form>
	</div>
</x-guest-layout>
