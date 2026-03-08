@props(['active'])

@php
$classes = ($active ?? false)
            ? 'font-ui block w-full border-l-4 border-slate-950 bg-slate-100 py-2 ps-3 pe-4 text-start text-base font-semibold text-slate-950 transition duration-150 ease-in-out focus:outline-none'
            : 'font-ui block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-semibold text-slate-600 transition duration-150 ease-in-out hover:border-slate-300 hover:bg-slate-50 hover:text-slate-950 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
