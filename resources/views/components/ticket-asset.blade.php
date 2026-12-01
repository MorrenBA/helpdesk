@php
    $asset = $ticket->asset;
    $assetName = $ticket->asset_name ?? $asset?->name;
    $assetIdentifier = $ticket->asset_identifier ?? $asset?->identifier;
@endphp

@if($assetName)
    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 rounded-xl bg-indigo-500/[0.06] px-4 py-3 ring-1 ring-indigo-400/15">
        <span class="inline-flex items-center gap-2 text-xs font-semibold text-indigo-300">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17.25h6m-9 3h12a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0018 4.5H6a2.25 2.25 0 00-2.25 2.25v11.25A2.25 2.25 0 006 20.25z"/></svg>
            Aset Terdaftar
        </span>
        <span class="text-xs font-semibold text-slate-200">{{ $assetName }}</span>
        @if($assetIdentifier)
            <span class="font-mono text-[11px] text-slate-400">{{ $assetIdentifier }}</span>
        @endif
        @if($asset)
            <span class="rounded-md bg-white/[0.05] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-400 ring-1 ring-white/[0.08]">{{ $asset->typeLabel() }}</span>
            @if($asset->location)
                <span class="text-[11px] text-slate-500">{{ $asset->location->name }}</span>
            @endif
        @endif
    </div>
@endif
