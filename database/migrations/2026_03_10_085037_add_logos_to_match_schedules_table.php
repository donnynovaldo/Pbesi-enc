<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('match_schedules', function (Blueprint $table) {
            $table->string('logo1')->nullable(); // Logo untuk Tim 1
            $table->string('logo2')->nullable(); // Logo untuk Tim 2
        });
    }

    public function down(): void
    {
        Schema::table('match_schedules', function (Blueprint $table) {
            $table->dropColumn(['logo1', 'logo2']);
        });
    }
};
