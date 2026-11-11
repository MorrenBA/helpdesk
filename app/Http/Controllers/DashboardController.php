<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PdfService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'technician' => $this->technicianDashboard($user),
            default => redirect()->route('user.tickets.index'),
        };
    }

    private function adminDashboard()
    {
        $stats = [
            'total' => Ticket::count(),
            'pending' => Ticket::where('status', 'pending')->count(),
            'on_progress' => Ticket::where('status', 'on_progress')->count(),
            'done' => Ticket::where('status', 'done')->count(),
            'rejected' => Ticket::where('status', 'rejected')->count(),
            'waiting_approval' => Ticket::where('waiting_approval', true)->count(),
        ];

        $techStats = [
            'total' => User::where('role', 'technician')->count(),
            'ready' => User::where('role', 'technician')->where('technician_status', 'ready')->count(),
            'busy' => User::where('role', 'technician')->where('technician_status', '!=', 'ready')->count(),
        ];

        $techLoad = User::where('role', 'technician')
            ->select('id', 'name', 'technician_status')
            ->withCount(['assignedTickets as active_count' => fn ($q) => $q->where('status', '!=', 'done')])
            ->withCount(['assignedTickets as done_count' => fn ($q) => $q->where('status', 'done')])
            ->orderBy('name')
            ->get();

        $waiting = Ticket::where('waiting_approval', true)
            ->with('user', 'category')
            ->orderByUrgency()
            ->take(6)
            ->get();

        $categories = Category::withCount('tickets')->get()
            ->filter(fn ($c) => $c->tickets_count > 0)
            ->sortByDesc('tickets_count')
            ->values();
        $recent = Ticket::with('user', 'category')->orderByUrgency()->take(5)->get();

        $reportMonths = PdfService::MONTHS;

        return view('admin.dashboard', compact('stats', 'techStats', 'techLoad', 'waiting', 'categories', 'recent', 'reportMonths'));
    }

    private function technicianDashboard(User $user)
    {
        $assigned = Ticket::where('assigned_to', $user->id);

        $stats = [
            'total' => (clone $assigned)->count(),
            'not_started' => (clone $assigned)
                ->where('status', 'on_progress')
                ->where('waiting_approval', false)
                ->whereNull('started_at')
                ->count(),
            'on_progress' => (clone $assigned)
                ->where('status', 'on_progress')
                ->where('waiting_approval', false)
                ->whereNotNull('started_at')
                ->count(),
            'done' => (clone $assigned)->where('status', 'done')->count(),
            'waiting_approval' => (clone $assigned)->where('waiting_approval', true)->count(),
            'revision' => (clone $assigned)
                ->whereNotNull('rejection_reason')
                ->where('waiting_approval', false)
                ->where('status', '!=', 'done')
                ->count(),
        ];

        $active = (clone $assigned)->with('category')
            ->where('status', '!=', 'done')
            ->orderByUrgency()
            ->take(5)
            ->get();

        $rejected = (clone $assigned)->with('category')
            ->whereNotNull('rejection_reason')
            ->where('waiting_approval', false)
            ->where('status', '!=', 'done')
            ->orderByDesc('rejected_at')
            ->take(5)
            ->get();

        $categories = Category::withCount(['tickets' => fn ($q) => $q->where('assigned_to', $user->id)])->get()
            ->filter(fn ($c) => $c->tickets_count > 0)
            ->sortByDesc('tickets_count')
            ->values();

        return view('technician.dashboard', compact('stats', 'active', 'rejected', 'categories'));
    }
}
