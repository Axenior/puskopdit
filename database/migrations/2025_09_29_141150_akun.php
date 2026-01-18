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
        Schema::create('akun', function (Blueprint $table) {
            $table->string('kode')->primary();
            $table->string('nama')->unique();
            $table->enum('kategori', ['Asset Lancar', 'Asset Tidak Lancar', 'Asset Tetap', 'Kewajiban Jangka Pendek', 'Kewajiban Jangka Panjang', 'Ekuitas']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akun');
    }
};
