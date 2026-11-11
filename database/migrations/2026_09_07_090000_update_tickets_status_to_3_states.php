<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('open', 'assigned', 'in_progress', 'resolved', 'closed', 'pending', 'on_progress', 'done') NOT NULL DEFAULT 'pending'");
        }

        DB::statement("UPDATE tickets SET status = 'pending' WHERE status IN ('open', 'assigned')");
        DB::statement("UPDATE tickets SET status = 'on_progress' WHERE status = 'in_progress'");
        DB::statement("UPDATE tickets SET status = 'done' WHERE status IN ('resolved', 'closed')");

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('pending', 'on_progress', 'done') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('open', 'assigned', 'in_progress', 'resolved', 'closed') NOT NULL DEFAULT 'open'");
        }
    }
};