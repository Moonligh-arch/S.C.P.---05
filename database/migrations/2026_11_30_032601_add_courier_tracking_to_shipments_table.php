<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->foreignId('courier_user_id')
                ->nullable()
                ->after('order_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->string('status', 40)->default('handed_to_courier')->after('tracking_number');
            $table->string('tracking_number', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('shipments')
            ->whereNull('tracking_number')
            ->update(['tracking_number' => '']);

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_user_id');
            $table->dropColumn('status');
            $table->string('tracking_number', 100)->nullable(false)->change();
        });
    }
};
