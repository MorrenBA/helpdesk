<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('assigned_at')->nullable()->after('assigned_to');
            $table->timestamp('response_due_at')->nullable()->after('assigned_at');
            $table->unsignedInteger('timeout_count')->default(0)->after('response_due_at');
            $table->timestamp('last_timeout_at')->nullable()->after('timeout_count');
            $table->index('response_due_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex(['response_due_at']);
            $table->dropColumn([
                'assigned_at',
                'response_due_at',
                'timeout_count',
                'last_timeout_at',
            ]);
        });
    }
};
