<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->integer('price')->default(0);
            $table->integer('originalPrice')->nullable();
            $table->string('category')->default('apparel');
            $table->string('badge')->nullable();
            $table->string('img')->nullable();
            $table->string('sizes')->nullable(); // Disimpan sebagai string S,M,L
            $table->string('url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_items');
    }
};
