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
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->dropColumn([
                'part_number',
                'part_name',
                'quantity',
                'info_price',
                'preferred_vendor',
                'sub_total',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->string('part_number');
            $table->string('part_name');
            $table->integer('quantity');
            $table->decimal('info_price', 15, 2)->nullable();
            $table->string('preferred_vendor')->nullable();
            $table->decimal('sub_total', 15, 2)->nullable();
        });
    }
};
