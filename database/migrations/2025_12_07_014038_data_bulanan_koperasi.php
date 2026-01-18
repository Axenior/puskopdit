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
        Schema::create('data_bulanan_koperasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('koperasi_id')->constrained('koperasi')->onDelete('cascade');
            $table->foreignId('periode_id')->constrained('periode')->onDelete('cascade');
            $table->foreignId('data_bulanan_id')->constrained('data_bulanan')->onDelete('cascade');

            // $table->string('kode_akun');
            // $table->foreign('kode_akun')->references('kode')->on('akun')->onDelete('cascade');

            $table->bigInteger('nilai')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_bulanan_koperasi');
    }
};
