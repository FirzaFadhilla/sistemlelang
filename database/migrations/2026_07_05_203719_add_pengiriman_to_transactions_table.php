<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Menambahkan 2 kolom baru untuk fitur Dummy Ongkir
            $table->string('no_hp')->nullable();
            $table->string('nama_kurir')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'nama_kurir']);
        });
    }
};