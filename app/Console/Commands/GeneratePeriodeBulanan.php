<?php
// app/Console/Commands/GeneratePeriodeBulanan.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Periode;
use Carbon\Carbon;

class GeneratePeriodeBulanan extends Command
{
    protected $signature = 'periode:generate';
    protected $description = 'Generate periode otomatis setiap bulan';

    public function handle()
    {
        $now = Carbon::now();
        $tahun = $now->year;
        $bulan = $now->month;

        $exists = Periode::where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->exists();

        if (!$exists) {
            Periode::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'harga_pasar' => 0,
                'inflasi' => 0,
            ]);

            $this->info("Periode $bulan-$tahun berhasil dibuat.");
        } else {
            $this->info("Periode $bulan-$tahun sudah ada.");
        }
    }
}
