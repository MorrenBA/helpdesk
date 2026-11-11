<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum role manual via DB statement untuk menambah 'technician'.
        // MODIFY COLUMN hanya ada di MySQL.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user', 'technician') DEFAULT 'user'");
        }

        // SQLite (test :memory:) tidak punya MODIFY COLUMN, jadi role dibuat ulang
        // agar CHECK constraint ikut mengizinkan nilai 'technician'.
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'user', 'technician'])->default('user');
            });
        }
        
        Schema::table('users', function (Blueprint $table) {
            $table->enum('technician_status', ['ready', 'on_progress'])->default('ready')->after('role');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->dateTime('scheduled_at')->nullable()->after('status');
            $table->string('proof_attachment')->nullable()->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['scheduled_at', 'proof_attachment']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('technician_status');
        });
        
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user') DEFAULT 'user'");
        }
    }
};
