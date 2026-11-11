<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $categories = Category::all();
        $locations = Location::all();

        $activeTicket = Ticket::ownedBy(auth()->id())
            ->where('status', '!=', 'done')
            ->orderByUrgency()
            ->first();

        $hasActiveTicket = $activeTicket !== null;

        return view('user.tickets.create', compact(
            'categories',
            'locations',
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
            'category_id' => 'required|exists:categories,id',
            'sub_item_id' => 'required|exists:sub_items,id',
            'brand_id' => 'required|exists:brands,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $subItem = SubItem::findOrFail($validated['sub_item_id']);
        $brand = Brand::findOrFail($validated['brand_id']);
        $location = Location::findOrFail($validated['location_id']);

        $validated['subject'] = $subItem->name.' '.$brand->name.' - '.$location->name;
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

        $ticket->load('replies.user', 'category', 'subItem', 'brand', 'location', 'assignee');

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

    public function getSubItems(Request $request)
    {
        $subItems = SubItem::where('category_id', $request->category_id)->get(['id', 'name']);
        return response()->json($subItems);
    }

    public function getBrands(Request $request)
    {
        $brands = Brand::where('sub_item_id', $request->sub_item_id)->get(['id', 'name']);
        return response()->json($brands);
    }
}
