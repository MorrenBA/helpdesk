<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Status 'rejected' untuk tiket baru yang fotonya ditolak admin (Perlu Revisi).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('pending', 'rejected', 'on_progress', 'done') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('pending', 'on_progress', 'done') NOT NULL DEFAULT 'pending'");
        }
    }
};