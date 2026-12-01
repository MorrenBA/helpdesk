<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportRequest;
use App\Models\SparePartRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PdfService;
use App\Services\TicketTimeoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::with('user', 'category', 'assignee', 'pendingSparePartRequest')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->filter === 'waiting_approval', fn ($q) => $q->where('waiting_approval', true))
            ->when($request->filter === 'spare_part', fn ($q) => $q->whereHas('pendingSparePartRequest'))
            ->orderByUrgency()
            ->paginate(15);

        $validationCount = Ticket::where('waiting_approval', true)->count();
        $sparePartCount = SparePartRequest::where('status', SparePartRequest::STATUS_PENDING)->count();

        return view('admin.tickets.index', compact('tickets', 'validationCount', 'sparePartCount'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(
            'replies.user',
            'user',
            'category',
            'subItem',
            'brand',
            'location',
            'asset',
            'assignee',
            'sparePartRequests.sparePart',
            'pendingSparePartRequest.sparePart',
            'approvedSparePartRequest.sparePart',
        );

        $technicians = User::where('role', 'technician')->get();

        return view('admin.tickets.show', compact('ticket', 'technicians'));
    }

    public function report(ReportRequest $request)
    {
        $query = Ticket::with('user', 'category');

        if ($request->isMonthly()) {
            $month = $request->integer('month');
            $year = $request->integer('year');

            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);

            $periodLabel = PdfService::monthName($month).' '.$year;
            $fileName = 'laporan-tiket-'.$year.'-'.str_pad((string) $month, 2, '0', STR_PAD_LEFT);
        } else {
            $from = $request->dateFrom('from');
            $to = $request->dateFrom('to')->endOfDay();

            $query->whereBetween('created_at', [$from, $to]);

            $periodLabel = $from->format('d/m/Y').' - '.$to->format('d/m/Y');
            $fileName = 'laporan-tiket-'.$from->format('Ymd').'-'.$to->format('Ymd');
        }

        $tickets = $query->orderByDesc('created_at')->get();

        return PdfService::report($tickets, $periodLabel, $fileName);
    }

    public function assign(
        Request $request,
        Ticket $ticket,
        TicketTimeoutService $timeoutService,
    ) {
        if ($ticket->assigned_to) {
            $current = $ticket->assignee->name ?? 'teknisi terpilih';

            return back()->with('error', 'Tiket ini sudah ditugaskan ke '.$current.' dan tidak dapat ditugaskan ulang.');
        }

        if ($ticket->waiting_approval || in_array($ticket->status, ['done', 'rejected'], true)) {
            return back()->with('error', 'Tiket ini tidak dapat ditugaskan pada statusnya saat ini.');
        }

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $technician = User::findOrFail($request->assigned_to);

        if ($technician->role !== 'technician') {
            return back()->with('error', 'User yang dipilih bukan teknisi.');
        }

        if ($technician->technician_status !== 'ready') {
            return back()->with('error', 'Teknisi '.$technician->name.' sedang sibuk dan tidak dapat ditugaskan.');
        }

        DB::transaction(function () use (
            $ticket,
            $technician,
            $timeoutService,
        ) {
            $ticket->update([
                'assigned_to' => $technician->id,
                'status' => 'on_progress',
            ]);

            $timeoutService->start($ticket);

            $technician->update(['technician_status' => 'on_progress']);
        });

        return back()->with('success', 'Tiket ditugaskan ke '.$technician->name.'. Timer respons dimulai.');
    }

    public function approve(Ticket $ticket)
    {
        $ticket->update([
            'status' => 'done',
            'waiting_approval' => false,
            'resolved_at' => now(),
            'response_due_at' => null,
        ]);

        // Teknisi baru berstatus Ready jika tidak ada tiket aktif lain
        $hasOtherActive = Ticket::where('assigned_to', $ticket->assigned_to)
            ->where('status', 'on_progress')
            ->where('waiting_approval', false)
            ->where('id', '!=', $ticket->id)
            ->exists();

        if (! $hasOtherActive) {
            User::where('id', $ticket->assigned_to)->update(['technician_status' => 'ready']);
        }

        return back()->with('success', 'Tiket disetujui dan ditandai selesai (done). Teknisi kini Ready.');
    }

    public function reject(Request $request, Ticket $ticket)
    {
        $isApprovalReject = $ticket->waiting_approval;
        $isSubmissionReject = $ticket->status === 'pending';

        if (! $isApprovalReject && ! $isSubmissionReject) {
            return back()->with('error', 'Tiket ini tidak sedang menunggu validasi dan tidak berstatus pending.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|min:3|max:1000',
        ]);

        // Penolakan bukti penyelesaian dari teknisi (waiting_approval).
        if ($isApprovalReject) {
            $ticket->update([
                'status' => 'on_progress',
                'waiting_approval' => false,
                'proof_attachment' => null,
                'rejection_reason' => $request->rejection_reason,
                'rejected_at' => now(),
                'response_due_at' => null,
            ]);

            // Catat alasan penolakan ke log diskusi (internal: hanya admin & teknisi yang melihat).
            $ticket->replies()->create([
                'user_id' => auth()->id(),
                'message' => 'Validasi ditolak: '.$request->rejection_reason,
                'is_internal_note' => true,
            ]);

            return back()->with('success', 'Validasi ditolak. Tiket kembali ke On Progress dengan alasan penolakan yang terkirim ke teknisi.');
        }

        // Penolakan tiket baru dari user karena foto lampiran tidak valid/ngawur.
        $ticket->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_at' => now(),
        ]);

        // Alasan terlihat oleh user di halaman detail tiket (bukan catatan internal).
        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => 'Tiket ditolak berikut alasan: '.$request->rejection_reason,
            'is_internal_note' => false,
        ]);

        return back()->with('success', 'Tiket ditolak. Status menjadi Ditolak / Perlu Revisi; user dapat mengganti foto lampiran pada tiket yang sama.');
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required|string',
            'is_internal_note' => 'nullable|boolean',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_internal_note' => $request->boolean('is_internal_note'),
        ]);

        if ($ticket->status === 'pending') {
            $ticket->update(['status' => 'on_progress']);
        }

        return back()->with('success', 'Balasan terkirim.');
    }
}
