@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-start text-base font-semibold text-amber-900 transition duration-150 ease-in-out'
            : 'block w-full rounded-2xl border border-transparent px-4 py-3 text-start text-base font-medium text-slate-600 transition duration-150 ease-in-out hover:border-slate-200 hover:bg-slate-50 hover:text-slate-950';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
