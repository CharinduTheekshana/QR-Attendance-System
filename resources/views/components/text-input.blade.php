@props(['disabled' => false])

<input
	@disabled($disabled)
	{{ $attributes->merge([
		'class' => 'block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 shadow focus:border-emerald-500 focus:ring-emerald-500 focus:outline-none focus:ring-2'
	]) }}
>
