<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\UserAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $query = Ticket::with('category', 'assignee')->ownedBy($userId);

        $status = $request->string('status')->toString();
        $status = in_array($status, ['pending', 'on_progress', 'done', 'rejected'], true) ? $status : null;

        $stats = [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'on_progress' => (clone $query)->where('status', 'on_progress')->count(),
            'done' => (clone $query)->where('status', 'done')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
        ];

        $tickets = $query
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByUrgency()
            ->paginate(10);

        return view('user.tickets.index', compact('tickets', 'stats', 'status'));
    }

    public function create()
    {
        $assets = auth()->user()->userAssets()->active()
            ->with('category', 'subItem', 'brand', 'location')
            ->latest()
            ->get();

        $activeTicket = Ticket::ownedBy(auth()->id())
            ->where('status', '!=', 'done')
            ->orderByUrgency()
            ->first();

        $hasActiveTicket = $activeTicket !== null;

        return view('user.tickets.create', compact(
            'assets',
            'activeTicket',
            'hasActiveTicket',
        ));
    }

    public function store(Request $request)
    {
        if (Ticket::ownedBy(auth()->id())->where('status', '!=', 'done')->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'active_ticket' => 'Anda memiliki tiket yang sedang diproses. Harap tunggu hingga tiket sebelumnya selesai (Done) sebelum membuat tiket baru.',
                ]);
        }

        $validated = $request->validate([
            'user_asset_id' => ['required', 'exists:user_assets,id'],
            'description' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $asset = auth()->user()->userAssets()->active()
            ->find($validated['user_asset_id']);

        if (! $asset) {
            throw ValidationException::withMessages([
                'user_asset_id' => 'Pilih aset yang terdaftar atas nama Anda.',
            ]);
        }

        if (! $asset->category_id) {
            throw ValidationException::withMessages([
                'user_asset_id' => 'Aset ini belum memiliki kategori. Hubungi admin untuk melengkapi data aset.',
            ]);
        }

        $validated['user_asset_id'] = $asset->id;
        $validated['asset_name'] = $asset->name;
        $validated['asset_identifier'] = $asset->identifier;
        $validated['category_id'] = $asset->category_id;
        $validated['sub_item_id'] = $asset->sub_item_id;
        $validated['brand_id'] = $asset->brand_id;
        $validated['location_id'] = $asset->location_id;
        $validated['subject'] = $this->assetSubject($asset);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';
        $validated['ticket_number'] = Ticket::nextTicketNumber();

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('tickets', 'public');
        }

        $ticket = Ticket::create($validated);

        return redirect()
            ->route('user.tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat: '.$ticket->ticket_number);
    }

    public function show(Ticket $ticket)
    {
        abort_if($ticket->user_id !== auth()->id(), 403);

        $ticket->load('replies.user', 'category', 'subItem', 'brand', 'location', 'asset', 'assignee');

        return view('user.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_if($ticket->user_id !== auth()->id(), 403);

        $request->validate([
            'message' => 'required|string',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        if ($ticket->status === 'done') {
            $ticket->update(['status' => 'pending']);
        }

        return back()->with('success', 'Balasan terkirim.');
    }

    /**
     * Opsi A: user mengganti foto lampiran pada tiket yang sama setelah ditolak admin.
     */
    public function resubmit(Request $request, Ticket $ticket)
    {
        abort_if($ticket->user_id !== auth()->id(), 403);

        if ($ticket->status !== 'rejected') {
            return back()->with('error', 'Tiket ini tidak berstatus Ditolak, sehingga tidak dapat mengirim ulang bukti.');
        }

        $request->validate([
            'attachment' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($ticket->attachment) {
            Storage::disk('public')->delete($ticket->attachment);
        }

        $path = $request->file('attachment')->store('tickets', 'public');

        $ticket->update([
            'status' => 'pending',
            'attachment' => $path,
            'rejection_reason' => null,
            'rejected_at' => null,
        ]);

        return redirect()
            ->route('user.tickets.show', $ticket)
            ->with('success', 'Bukti foto dikirim ulang. Tiket kembali ke antrean Pending untuk diverifikasi ulang.');
    }

    private function assetSubject(UserAsset $asset): string
    {
        $subject = $asset->displayName();

        if ($asset->location) {
            $subject .= ' - '.$asset->location->name;
        }

        return mb_substr($subject, 0, 255);
    }
}
