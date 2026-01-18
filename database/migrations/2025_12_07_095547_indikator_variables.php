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
        // Schema::create('indikator_variables', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('indikator_id')
        //         ->constrained('indikator')
        //         ->onDelete('cascade');

        //     $table->string('nama'); // misal: TOTAL_DCR
        //     $table->string('tipe_sumber'); // akun | sub_akun | data_bulanan | custom
        //     $table->string('kode_sumber')->nullable();
        //     // contoh:
        //     // akun = "511"
        //     // data_bulanan = "kelalaian_gt_12"
        //     // custom = null (akan dihitung manual di backend)

        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indikator_variables');
    }
};
