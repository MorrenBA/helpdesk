<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TicketTimeoutService
{
    public function start(Ticket $ticket): void
    {
        $ticket->update([
            'assigned_at' => now(),
            'response_due_at' => now()->addMinutes(Setting::assignmentTimeoutMinutes()),
        ]);
    }

    public function stop(Ticket $ticket): void
    {
        if ($ticket->response_due_at) {
            $ticket->update(['response_due_at' => null]);
        }
    }

    public function resume(Ticket $ticket): void
    {
        if ($ticket->status !== 'on_progress' || $ticket->started_at) {
            return;
        }

        $ticket->update([
            'assigned_at' => now(),
            'response_due_at' => now()->addMinutes(Setting::assignmentTimeoutMinutes()),
        ]);
    }

    public function expireOverdue(): int
    {
        $now = now();
        $ticketIds = Ticket::query()
            ->where('status', 'on_progress')
            ->where('waiting_approval', false)
            ->whereNotNull('assigned_to')
            ->whereNotNull('response_due_at')
            ->where('response_due_at', '<=', $now)
            ->pluck('id');

        $expired = 0;

        foreach ($ticketIds as $ticketId) {
            DB::transaction(function () use ($ticketId, $now, &$expired) {
                $ticket = Ticket::query()
                    ->where('id', $ticketId)
                    ->lockForUpdate()
                    ->first();

                if (! $ticket || ! $this->isOverdue($ticket, $now)) {
                    return;
                }

                $technicianId = $ticket->assigned_to;

                $ticket->update([
                    'status' => 'pending',
                    'assigned_to' => null,
                    'assigned_at' => null,
                    'started_at' => null,
                    'response_due_at' => null,
                    'last_timeout_at' => $now,
                    'timeout_count' => $ticket->timeout_count + 1,
                ]);

                $this->releaseTechnician($technicianId);
                $expired++;
            });
        }

        return $expired;
    }

    private function isOverdue(Ticket $ticket, $now): bool
    {
        return $ticket->status === 'on_progress'
            && ! $ticket->waiting_approval
            && $ticket->assigned_to !== null
            && $ticket->response_due_at !== null
            && $ticket->response_due_at->lessThanOrEqualTo($now);
    }

    private function releaseTechnician(?int $technicianId): void
    {
        if (! $technicianId) {
            return;
        }

        $hasOtherActive = Ticket::query()
            ->where('assigned_to', $technicianId)
            ->where('status', 'on_progress')
            ->where('waiting_approval', false)
            ->exists();

        if (! $hasOtherActive) {
            User::query()
                ->where('id', $technicianId)
                ->where('role', 'technician')
                ->update(['technician_status' => 'ready']);
        }
    }
}
