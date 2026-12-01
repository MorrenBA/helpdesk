@props(['ticket'])

@if ($ticket->response_due_at && $ticket->status === 'on_progress' && ! $ticket->waiting_approval)
    <span x-data="ticketCountdown('{{ $ticket->response_due_at->toIso8601String() }}')"
          x-bind:class="danger
              ? 'border-rose-400/30 bg-rose-500/[0.08] text-rose-300'
              : 'border-amber-400/25 bg-amber-500/[0.08] text-amber-300'"
          class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-xs font-semibold">
        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
             stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span x-text="label" class="font-mono"></span>
    </span>
@else
    <span class="text-xs text-slate-500">-</span>
@endif
