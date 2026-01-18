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
        Schema::create('sub_akun_koperasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('koperasi_id')->constrained('koperasi')->onDelete('cascade');
            $table->foreignId('sub_akun_id')->constrained('sub_akun')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_akun_koperasi');
    }
};
