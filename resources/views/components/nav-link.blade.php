@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-4 py-2 rounded-xl bg-white/[0.08] text-sm font-semibold text-white border border-white/[0.12] shadow-sm shadow-indigo-500/10 focus:outline-none transition-all duration-200'
            : 'inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.06] focus:outline-none transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
