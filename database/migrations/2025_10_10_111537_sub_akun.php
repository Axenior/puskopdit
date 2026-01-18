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
        Schema::create('sub_akun', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            // $table->boolean('is_negative')->default(false);

            $table->string('kode_akun');
            $table->foreign('kode_akun')->references('kode')->on('akun')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_akun');
    }
};
