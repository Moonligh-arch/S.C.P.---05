<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->tinyInteger('rating')->unsigned(); // 1–5
            $table->text('komentar')->nullable();
            $table->timestamps();

            // Satu user hanya bisa ulasan sekali per produk
            $table->unique(['produk_id', 'user_id'], 'ulasan_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
