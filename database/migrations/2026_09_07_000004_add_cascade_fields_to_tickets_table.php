<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('sub_item_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->after('sub_item_id')->constrained()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->after('brand_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['sub_item_id']);
            $table->dropForeign(['brand_id']);
            $table->dropForeign(['location_id']);
            $table->dropColumn(['sub_item_id', 'brand_id', 'location_id']);
        });
    }
};
