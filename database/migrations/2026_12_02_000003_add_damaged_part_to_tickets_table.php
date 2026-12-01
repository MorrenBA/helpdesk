<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('damaged_spare_part_id')
                ->nullable()
                ->after('asset_identifier')
                ->constrained('spare_parts')
                ->nullOnDelete();
            $table->string('damaged_part_name')->nullable()->after('damaged_spare_part_id');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['damaged_spare_part_id']);
            $table->dropColumn(['damaged_spare_part_id', 'damaged_part_name']);
        });
    }
};
