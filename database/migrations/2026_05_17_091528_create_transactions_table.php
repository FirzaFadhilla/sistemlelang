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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('user_id'); // ID Akun pemenang lelang
            $table->integer('total_price'); // Harga bid tertinggi saat lelang berakhir
            
            // Tmbahan: Kolom untuk mencatat 5% komisi admin
            $table->integer('admin_fee')->default(0); 
            
            // Kolom untuk pengiriman dan pelunasan 100%
            $table->string('nama_penerima')->nullable();
            $table->text('alamat')->nullable();
            $table->string('bukti_transfer')->nullable();
            
            // Status: pending (Belum Bayar), waiting_approval (Menunggu ACC), completed (Lunas & Dikirim)
            $table->string('status')->default('pending'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};