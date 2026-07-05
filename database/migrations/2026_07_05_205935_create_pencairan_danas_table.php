<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencairan_danas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Siapa yang menarik dana
            $table->bigInteger('nominal');         // Berapa jumlahnya
            $table->string('nama_bank');           // BCA, Mandiri, dll
            $table->string('nomor_rekening');
            $table->string('atas_nama');
            $table->string('status')->default('pending'); // pending, success, rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencairan_danas');
    }
};