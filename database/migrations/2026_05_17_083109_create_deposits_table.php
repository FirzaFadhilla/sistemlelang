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
    Schema::create('deposits', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // Menyimpan id_akun
        $table->unsignedBigInteger('item_id'); // Menyimpan id barang
        $table->integer('amount'); // Nominal 10%
        $table->string('status')->default('paid'); // Status pembayaran
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
