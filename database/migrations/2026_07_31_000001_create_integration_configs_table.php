<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('integration_configs', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insert default configuration keys
        $defaults = [
            ['key' => 'integration_hub_url', 'value' => null],
            ['key' => 'schedule_interval', 'value' => '*/5 * * * *'],
            ['key' => 'username', 'value' => null],
            ['key' => 'password', 'value' => null],
        ];

        DB::table('integration_configs')->insert($defaults);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integration_configs');
    }
};
