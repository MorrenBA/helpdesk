<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('user_asset_id')->nullable()->after('location_id')
                ->constrained('user_assets')->nullOnDelete();
            $table->string('asset_name')->nullable()->after('user_asset_id');
            $table->string('asset_identifier')->nullable()->after('asset_name');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['user_asset_id']);
            $table->dropColumn(['user_asset_id', 'asset_name', 'asset_identifier']);
        });
    }
};
