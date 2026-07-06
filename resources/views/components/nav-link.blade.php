@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold leading-5 text-amber-900 shadow-sm shadow-amber-100 transition duration-150 ease-in-out'
            : 'flex items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-sm font-medium leading-5 text-slate-600 transition duration-150 ease-in-out hover:border-slate-200 hover:bg-slate-50 hover:text-slate-950';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
