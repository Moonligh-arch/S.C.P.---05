<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spesifikasi_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('nama_spek', 150);  // e.g. "Layar", "Baterai", "Prosesor"
            $table->string('nilai_spek', 255); // e.g. "6.7 inci AMOLED 120Hz"
            $table->unsignedTinyInteger('urutan')->default(0); // untuk pengurutan tampilan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spesifikasi_produk');
    }
};
