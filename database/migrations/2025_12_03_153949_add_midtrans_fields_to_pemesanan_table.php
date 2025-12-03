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
        Schema::table('pemesanan', function (Blueprint $table) {
            // 1. MENAMBAH KOLOM total_bayar (karena tidak ada di DB yang diimpor)
            // Kolom ini diletakkan setelah 'jam_selesai_sewa'
            $table->decimal('total_bayar', 10, 2)->default(0.00)->after('jam_selesai_sewa');

            // 2. MENAMBAH KOLOM MIDTRANS BARU
            $table->string('status_pembayaran')->default('pending')->after('total_bayar'); // pending, success, failure
            $table->string('snap_token')->nullable()->after('status_pembayaran'); // Token Midtrans
            $table->string('order_id')->nullable()->unique()->after('snap_token'); // Order ID unik
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn('order_id');
            $table->dropColumn('snap_token');
            $table->dropColumn('status_pembayaran');
            $table->dropColumn('total_bayar');
        });
    }
};