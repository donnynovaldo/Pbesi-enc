<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('match_schedules', function (Blueprint $table) {
            $table->string('game')->nullable();
            $table->string('group')->nullable();
            $table->integer('score1')->nullable();
            $table->integer('score2')->nullable();
            $table->text('description')->nullable();
            $table->string('venue')->nullable();
            $table->string('patch')->nullable();
            $table->string('referee')->nullable();
            $table->string('mvp')->nullable();
            $table->string('attendance')->nullable();
            $table->string('viewership')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('match_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'game',
                'group',
                'score1',
                'score2',
                'description',
                'venue',
                'patch',
                'referee',
                'mvp',
                'attendance',
                'viewership'
            ]);
        });
    }
};
