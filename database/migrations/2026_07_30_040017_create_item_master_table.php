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
        Schema::create('item_master', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('name');
            $table->string('foreign_name')->nullable();
            $table->enum('item_group', ['Spareparts', 'Fluids', 'Services', 'Engines']);
            $table->boolean('inventory_item')->default(false);
            $table->string('unit_of_measure');
            $table->string('part_number')->nullable();
            $table->foreignId('preferred_vendor_id')->nullable()->constrained('vendor_master')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_master');
    }
};
