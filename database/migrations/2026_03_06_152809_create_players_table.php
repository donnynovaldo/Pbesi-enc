<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            // Info Utama
            $table->string('nickname');
            $table->string('name'); // Nama Asli
            $table->string('role');
            $table->string('game');
            $table->string('nationality')->default('INDONESIA ID');
            $table->string('image')->nullable();

            // Statistik & Hero 
            $table->text('favorite_heroes')->nullable();
            $table->text('signature_heroes')->nullable();
            $table->string('dob')->nullable();
            $table->string('win_rate')->nullable();

            // Biodata
            $table->string('age')->nullable();
            $table->string('origin')->nullable();
            $table->string('current_club')->nullable();
            $table->string('career_start')->nullable(); // Tahun saja

            // Social Media
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();

            // Prestasi
            $table->text('achievements')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
