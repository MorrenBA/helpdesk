<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tiket yang sudah ditugaskan ke teknisi kini langsung berstatus on_progress,
        // bukan lagi pending (sejak alur assign baru).
        DB::table('tickets')
            ->where('status', 'pending')
            ->whereNotNull('assigned_to')
            ->update(['status' => 'on_progress']);

        // Teknisi yang masih memegang tiket aktif ditandai Sibuk.
        $busyTechIds = DB::table('tickets')
            ->whereNotNull('assigned_to')
            ->where('status', 'on_progress')
            ->distinct()
            ->pluck('assigned_to');

        if ($busyTechIds->isNotEmpty()) {
            DB::table('users')
                ->whereIn('id', $busyTechIds)
                ->update(['technician_status' => 'on_progress']);
        }
    }

    public function down(): void
    {
        // Balikkan tiket yang belum benar-benar dikerjakan ke pending (best-effort).
        DB::table('tickets')
            ->where('status', 'on_progress')
            ->whereNotNull('assigned_to')
            ->whereNull('started_at')
            ->where('waiting_approval', false)
            ->update(['status' => 'pending']);

        // Teknisi tanpa tiket aktif dikembalikan ke Ready.
        $activeTechIds = DB::table('tickets')
            ->whereNotNull('assigned_to')
            ->where('status', 'on_progress')
            ->distinct()
            ->pluck('assigned_to');

        DB::table('users')
            ->where('role', 'technician')
            ->when($activeTechIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $activeTechIds))
            ->update(['technician_status' => 'ready']);
    }
};
