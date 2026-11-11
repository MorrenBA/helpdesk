@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2.5 rounded-xl text-start text-sm font-semibold text-white bg-white/[0.08] border border-white/[0.12] focus:outline-none transition-all duration-150'
            : 'block w-full px-4 py-2.5 rounded-xl text-start text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.06] focus:outline-none transition-all duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
