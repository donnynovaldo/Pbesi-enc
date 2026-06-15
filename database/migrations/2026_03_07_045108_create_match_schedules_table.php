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
        Schema::create('match_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('team1');
            $table->string('team2');
            $table->date('date'); // Sebaiknya pakai tipe 'date' untuk kemudahan filter nanti
            $table->string('time');
            $table->string('stage');
            $table->string('status')->default('Upcoming');
            $table->string('stream_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_schedules');
    }
};
