<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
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

        $ticket->load('replies.user', 'user', 'category');

        return view('technician.tickets.show', compact('ticket'));
    }

    public function start(Ticket $ticket)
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

        $ticket->update([
            'started_at' => now(),
        ]);

        return back()->with('success', 'Waktu mulai tercatat. Kerjakan tiket, lalu unggah bukti penyelesaian untuk dikirim ke admin.');
    }

    public function reply(Request $request, Ticket $ticket)
    {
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

        return back()->with('success', 'Balasan terkirim.');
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
