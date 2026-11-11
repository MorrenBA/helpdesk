<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTechnicianRequest;
use App\Http\Requests\Admin\UpdateTechnicianRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TechnicianController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $technicians = User::where('role', 'technician')
            ->when($request->technician_status, function ($q) use ($request) {
                $q->where('technician_status', $request->technician_status);
            })
            ->withCount([
                'assignedTickets as active_tickets_count' => fn ($q) => $q->where('status', '!=', 'done'),
            ])
            ->latest()
            ->paginate(12);

        return view('admin.technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('admin.technicians.create');
    }

    public function store(StoreTechnicianRequest $request)
    {
        $technician = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'technician',
            'technician_status' => 'ready',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.technicians.index')
            ->with('success', 'Akun teknisi '.$technician->name.' berhasil dibuat dan langsung aktif. Serahkan kredensial (email & kata sandi sementara) kepada teknisi.');
    }

    public function edit(User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        return view('admin.technicians.edit', compact('technician'));
    }

    public function update(UpdateTechnicianRequest $request, User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if (! $request->boolean('is_active')) {
            $this->blockDeactivateWithActiveTicket($technician);
        }

        $technician->update($data);

        return redirect()
            ->route('admin.technicians.index')
            ->with('success', 'Akun teknisi '.$technician->name.' berhasil diperbarui.');
    }

    public function toggleActive(User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        if ($technician->is_active) {
            $this->blockDeactivateWithActiveTicket($technician);

            $technician->update(['is_active' => false]);

            return back()->with('success', 'Akun teknisi '.$technician->name.' dinonaktifkan.');
        }

        $technician->update(['is_active' => true]);

        return back()->with('success', 'Akun teknisi '.$technician->name.' diaktifkan kembali.');
    }

    /**
     * Cegah menonaktifkan teknisi yang masih memegang tiket belum selesai.
     */
    private function blockDeactivateWithActiveTicket(User $technician): void
    {
        $hasActive = $technician->assignedTickets()
            ->where('status', '!=', 'done')
            ->exists();

        if ($hasActive) {
            redirect()
                ->back()
                ->with('error', 'Teknisi '.$technician->name.' masih memiliki tiket aktif. Selesaikan atau pindahkan tiketnya sebelum dinonaktifkan.')
                ->throwResponse();
        }
    }
}