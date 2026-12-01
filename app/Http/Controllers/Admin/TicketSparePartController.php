<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SparePart;
use App\Models\SparePartRequest;
use App\Models\Ticket;
use App\Services\TicketTimeoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketSparePartController extends Controller
{
    public function approve(
        Request $request,
        Ticket $ticket,
        SparePartRequest $sparePartRequest,
        TicketTimeoutService $timeoutService,
    ) {
        if (! $ticket->requiresSparePart()) {
            return back()->with('error', 'Tiket ini tidak memiliki permintaan spare part.');
        }

        $approvedRequest = DB::transaction(function () use ($ticket, $sparePartRequest) {
            $spareRequest = SparePartRequest::where('id', $sparePartRequest->id)
                ->where('ticket_id', $ticket->id)
                ->where('status', SparePartRequest::STATUS_PENDING)
                ->lockForUpdate()
                ->first();

            if (! $spareRequest) {
                return null;
            }

            $part = SparePart::where('id', $spareRequest->spare_part_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($part->stock < $spareRequest->quantity) {
                throw ValidationException::withMessages([
                    'spare_part_id' => 'Stok '.$part->name.' tidak mencukupi.',
                ]);
            }

            $part->decrement('stock', $spareRequest->quantity);

            $spareRequest->update([
                'status' => SparePartRequest::STATUS_APPROVED,
                'admin_id' => auth()->id(),
                'decided_at' => now(),
            ]);

            $ticket->refresh();

            if ($ticket->status === 'on_progress' && ! $ticket->started_at) {
                $ticket->update([
                    'started_at' => now(),
                    'response_due_at' => null,
                ]);
            }

            return $spareRequest;
        });

        if (! $approvedRequest) {
            return back()->with('error', 'Permintaan spare part sudah diproses.');
        }

        $timeoutService->stop($ticket->fresh());

        return back()->with('success', 'Spare part disetujui, stok diperbarui, dan pengerjaan tiket dimulai otomatis.');
    }

    public function reject(
        Request $request,
        Ticket $ticket,
        SparePartRequest $sparePartRequest,
        TicketTimeoutService $timeoutService,
    ) {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if (! $ticket->requiresSparePart()) {
            return back()->with('error', 'Tiket ini tidak memiliki permintaan spare part.');
        }

        $rejectedRequest = DB::transaction(function () use ($ticket, $sparePartRequest, $validated) {
            $spareRequest = SparePartRequest::where('id', $sparePartRequest->id)
                ->where('ticket_id', $ticket->id)
                ->where('status', SparePartRequest::STATUS_PENDING)
                ->lockForUpdate()
                ->first();

            if (! $spareRequest) {
                return null;
            }

            $spareRequest->update([
                'status' => SparePartRequest::STATUS_REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
                'admin_id' => auth()->id(),
                'decided_at' => now(),
            ]);

            return $spareRequest;
        });

        if (! $rejectedRequest) {
            return back()->with('error', 'Permintaan spare part sudah diproses.');
        }

        $timeoutService->resume($ticket->fresh());

        return back()->with('success', 'Permintaan spare part ditolak. Teknisi dapat mengajukan kembali.');
    }
}
