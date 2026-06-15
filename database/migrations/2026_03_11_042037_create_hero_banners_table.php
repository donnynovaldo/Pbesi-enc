<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('eventDate')->default('NOV 2026');
            $table->string('location')->default('RIYADH, KSA');
            $table->string('headlineMain')->default('INDONESIA AT');
            $table->string('headlineAccent')->default('ESPORTS NATIONS CUP');
            $table->text('subtitle')->nullable();
            $table->string('backgroundImage')->default('https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            $table->string('ctaNewsLabel')->default('Read Latest News');
            $table->string('ctaDetailsLabel')->default('Tournament Details');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_banners');
    }
};
