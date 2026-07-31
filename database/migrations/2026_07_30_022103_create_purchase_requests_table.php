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
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id();
            $table->string('requester');
            $table->string('department');
            $table->enum('urgency_level', ['Low', 'Moderate', 'High', 'Critical']);
            $table->date('request_date');
            $table->date('required_date');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->string('part_number');
            $table->string('part_name');
            $table->integer('quantity');
            $table->decimal('info_price', 15, 2)->nullable();
            $table->string('preferred_vendor')->nullable();
            $table->decimal('sub_total', 15, 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};
