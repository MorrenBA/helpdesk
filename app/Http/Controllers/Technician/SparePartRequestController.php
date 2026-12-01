<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\SparePart;
use App\Models\SparePartRequest;
use App\Models\Ticket;
use App\Services\TicketTimeoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SparePartRequestController extends Controller
{
    public function store(
        Request $request,
        Ticket $ticket,
        TicketTimeoutService $timeoutService,
    ) {
        if ($ticket->assigned_to !== Auth::id()) {
            abort(403);
        }

        if ($ticket->status !== 'on_progress') {
            return back()->with('error', 'Tiket ini tidak sedang dikerjakan.');
        }

        if ($ticket->waiting_approval || $ticket->started_at) {
            return back()->with('error', 'Tiket ini sudah tidak dapat mengajukan spare part.');
        }

        if (! $ticket->requiresSparePart()) {
            return back()->with('error', 'Tiket ini tidak memerlukan spare part.');
        }

        if ($ticket->sparePartRequests()->pending()->exists()) {
            return back()->with('error', 'Permintaan spare part masih menunggu persetujuan admin.');
        }

        if ($ticket->sparePartRequests()->approved()->exists()) {
            return back()->with('error', 'Spare part untuk tiket ini sudah disetujui.');
        }

        $validated = $request->validate([
            'spare_part_id' => 'required|exists:spare_parts,id',
            'quantity' => 'required|integer|min:1|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $part = SparePart::active()->findOrFail($validated['spare_part_id']);

        if ($part->sub_item_id !== $ticket->sub_item_id) {
            throw ValidationException::withMessages([
                'spare_part_id' => 'Pilih spare part yang sesuai dengan aset pada tiket ini.',
            ]);
        }

        if ($part->stock < $validated['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok spare part tidak mencukupi.',
            ]);
        }

        DB::transaction(function () use ($ticket, $part, $validated) {
            SparePartRequest::create([
                'ticket_id' => $ticket->id,
                'spare_part_id' => $part->id,
                'requested_by' => auth()->id(),
                'quantity' => $validated['quantity'],
                'note' => $validated['note'] ?? null,
                'status' => SparePartRequest::STATUS_PENDING,
            ]);

            $ticket->update(['response_due_at' => null]);
        });

        $timeoutService->stop($ticket);

        return back()->with('success', 'Permintaan spare part dikirim ke admin. Pengerjaan menunggu persetujuan.');
    }
}
