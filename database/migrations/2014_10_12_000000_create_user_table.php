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
       Schema::create('user', function (Blueprint $table) {
    $table->unsignedBigInteger('id_akun')->autoIncrement();
    
    $table->string('nama');
    $table->string('email')->unique();
    $table->enum('role', [0, 1, 2])->default(2);
    $table->boolean('status');
    $table->string('password');
    $table->string('hp', 13)->nullable();
    $table->string('foto')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
