@props(['active'])

@php
$classes = ($active ?? false)
            ? 'font-ui inline-flex items-center border-b-2 border-slate-950 px-1 pt-1 text-sm font-semibold leading-5 text-slate-950 transition duration-150 ease-in-out focus:outline-none'
            : 'font-ui inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-semibold leading-5 text-slate-500 transition duration-150 ease-in-out hover:border-slate-300 hover:text-slate-800 focus:outline-none focus:border-slate-300 focus:text-slate-800';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
