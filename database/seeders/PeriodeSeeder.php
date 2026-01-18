<?php

namespace Database\Seeders;

use App\Models\Periode;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PeriodeSeeder extends Seeder
{
  public function run(): void
  {
    $start = Carbon::create(2024, 1, 1);
    $end   = Carbon::now()->startOfMonth();

    $current = $start->copy();

    while ($current <= $end) {

      Periode::firstOrCreate(
        [
          'tahun' => $current->year,
          'bulan' => $current->month,
        ],
        [
          'harga_pasar' => fake()->randomFloat(2, 1, 5),
          'inflasi'     => fake()->randomFloat(2, 1, 5),
        ]
      );

      $current->addMonth();
    }
  }
}
