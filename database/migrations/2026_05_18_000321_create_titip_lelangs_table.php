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
        Schema::create('titip_lelangs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); 
            $table->unsignedBigInteger('kategori_id'); 
            $table->string('nama_barang');
            $table->integer('harga_awal');
            $table->text('deskripsi');
            $table->string('foto_barang');
            $table->string('file_ktp')->nullable(); 
            $table->string('file_ttd')->nullable(); 
            
            // KOLOM BARU UNTUK ALUR PENGIRIMAN KE ADMIN
            $table->string('resi_ke_admin')->nullable(); 

            // Status kini bisa berisi: pending, menunggu_barang, barang_dikirim, disetujui, ditolak
            $table->string('status')->default('pending'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titip_lelangs');
    }
};