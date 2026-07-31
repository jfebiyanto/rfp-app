<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->foreignId('item_master_id')->nullable()->constrained('item_master')->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained('vendor_master')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->dropForeign(['item_master_id']);
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['item_master_id', 'vendor_id']);
        });
    }
};
