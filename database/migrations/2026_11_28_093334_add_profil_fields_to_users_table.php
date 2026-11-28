<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('pembeli')->after('password');
            $table->string('telepon', 20)->nullable()->after('role');
            $table->text('alamat_pengiriman')->nullable()->after('telepon');
            $table->string('kota', 100)->nullable()->after('alamat_pengiriman');
            $table->string('provinsi', 100)->nullable()->after('kota');
            $table->string('kode_pos', 10)->nullable()->after('provinsi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'telepon',
                'alamat_pengiriman',
                'kota',
                'provinsi',
                'kode_pos',
            ]);
        });
    }
};
