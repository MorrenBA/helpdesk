@props(['label', 'value', 'accent' => 'indigo', 'icon' => null, 'hint' => null, 'href' => null, 'big' => null, 'unit' => null])

@php
    $styles = [
        'indigo'  => 'bg-indigo-500/[0.12] text-indigo-300 ring-indigo-400/20',
        'amber'   => 'bg-amber-500/[0.12] text-amber-300 ring-amber-400/20',
        'blue'    => 'bg-blue-500/[0.12] text-blue-300 ring-blue-400/20',
        'emerald' => 'bg-emerald-500/[0.12] text-emerald-300 ring-emerald-400/20',
        'violet'  => 'bg-violet-500/[0.12] text-violet-300 ring-violet-400/20',
        'rose'    => 'bg-rose-500/[0.12] text-rose-300 ring-rose-400/20',
    ];
    $chip = $styles[$accent] ?? $styles['indigo'];
    $wrapper = $href ? 'a' : 'div';
@endphp

<{{ $wrapper }}
    @if($href) href="{{ $href }}" @endif
    class="glass-card group block rounded-2xl p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-white/[0.14] hover:bg-white/[0.05]">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-400">{{ $label }}</p>
            <p class="mt-3 flex items-baseline gap-1.5 font-extrabold leading-none tracking-tight text-white {{ $big ? 'text-5xl' : 'text-4xl' }}">
                <span class="tabular-nums">{{ $value }}</span>
                @if($unit)
                    <span class="text-sm font-semibold tracking-normal text-slate-500">{{ $unit }}</span>
                @endif
            </p>
            @if($hint)
                <p class="mt-2.5 text-xs leading-relaxed text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        @if($icon)
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl ring-1 {{ $chip }}">
                {!! $icon !!}
            </span>
        @endif
    </div>
</{{ $wrapper }}>
