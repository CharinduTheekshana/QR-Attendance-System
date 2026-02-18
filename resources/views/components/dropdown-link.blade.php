@php
	$isDashboard = request()->routeIs(['dashboard', 'students.*', 'lecturers.*', 'lectures.*', 'profile.*', 'attendance.*']);

	$classes = $isDashboard
		? 'block w-full px-4 py-2 text-start text-sm leading-5 text-slate-100 hover:bg-slate-800 focus:outline-none focus:bg-slate-800 transition duration-150 ease-in-out'
		: 'block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
