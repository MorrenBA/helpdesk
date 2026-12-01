<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Services\TicketTimeoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechnicianTicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('category')
            ->where('assigned_to', Auth::id())
            ->orderByUrgency()
            ->get();

        return view('technician.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        if ($ticket->assigned_to !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $ticket->load(
            'replies.user',
            'user',
            'category',
            'subItem',
            'brand',
            'location',
            'asset',
            'sparePartRequests.sparePart',
            'pendingSparePartRequest.sparePart',
            'approvedSparePartRequest.sparePart',
        );

        $spareParts = SparePart::active()
            ->where('sub_item_id', $ticket->sub_item_id)
            ->orderBy('name')
            ->get();

        return view('technician.tickets.show', compact('ticket', 'spareParts'));
    }

    public function start(Ticket $ticket, TicketTimeoutService $timeoutService)
    {
        if ($ticket->assigned_to !== Auth::id()) {
            abort(403);
        }

        if ($ticket->status === 'done') {
            return back()->with('error', 'Tiket ini sudah selesai dan tidak dapat dikerjakan lagi.');
        }

        if ($ticket->waiting_approval) {
            return back()->with('error', 'Tiket ini sedang menunggu validasi admin.');
        }

        if ($ticket->started_at) {
            return back()->with('error', 'Pengerjaan tiket ini sudah dimulai sebelumnya.');
        }

        if ($ticket->requiresSparePart()) {
            if ($ticket->sparePartRequests()->pending()->exists()) {
                return back()->with('error', 'Permintaan spare part masih menunggu persetujuan admin.');
            }

            if (! $ticket->sparePartRequests()->approved()->exists()) {
                return back()->with('error', 'Ajukan spare part terlebih dahulu sebelum memulai pengerjaan.');
            }
        }

        $ticket->update([
            'started_at' => now(),
        ]);

        $timeoutService->stop($ticket);

        return back()->with('success', 'Pengerjaan dimulai. Batas waktu respons teknisi dibatalkan.');
    }

    public function reply(
        Request $request,
        Ticket $ticket,
        TicketTimeoutService $timeoutService,
    ) {
        if ($ticket->assigned_to !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $timeoutService->stop($ticket);

        return back()->with('success', 'Balasan terkirim. Batas waktu respons teknisi dibatalkan.');
    }

    public function resolve(Request $request, Ticket $ticket)
    {
        if ($ticket->assigned_to !== Auth::id()) {
            abort(403);
        }

        if (! $ticket->started_at) {
            return back()->with('error', 'Mulai pengerjaan terlebih dahulu sebelum mengirim bukti penyelesaian.');
        }

        $request->validate([
            'proof_attachment' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $path = $request->file('proof_attachment')->store('proofs', 'public');

        $ticket->update([
            'status' => 'on_progress',
            'waiting_approval' => true,
            'proof_attachment' => $path,
        ]);

        return back()->with('success', 'Penyelesaian dikirim. Menunggu validasi admin.');
    }
}
