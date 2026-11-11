<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
        });

        // Backfill penomoran dari tiket yang sudah ada. INSERT IGNORE hanya tersedia di MySQL.
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'INSERT IGNORE INTO ticket_sequences (year, last_number)
                 SELECT YEAR(created_at), COUNT(*) FROM tickets GROUP BY YEAR(created_at)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_sequences');
    }
};
