<?php

// namespace Database\Seeders;

// use App\Models\DataBulananKoperasi;
// use App\Models\Periode;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;

// class DataBulananKoperasiSeeder extends Seeder
// {
//   public function run()
//   {
//     $koperasiId = 1;

//     // 🔹 Ambil periode terbaru (bulan ini)
//     $periodeSekarang = Periode::orderBy('tahun', 'desc')
//       ->orderBy('bulan', 'desc')
//       ->first();

//     if (! $periodeSekarang) {
//       $this->command->error('Periode belum tersedia');
//       return;
//     }

//     // 🔹 Ambil periode bulan sama tahun lalu
//     $periodeTahunLalu = Periode::where('tahun', $periodeSekarang->tahun - 1)
//       ->where('bulan', $periodeSekarang->bulan)
//       ->first();

//     // ===============================
//     // NILAI BULAN INI (TETAP)
//     // ===============================
//     $bulanIni = [
//       1 => 271484593,
//       2 => 1728646176,
//       3 => 4814,
//       4 => 2468129491,
//       5 => 9060821973,
//     ];

//     // ===============================
//     // NILAI TAHUN LALU (TETAP)
//     // ===============================
//     $tahunLalu = [
//       1 => 245984593,
//       2 => 1428646176,
//       3 => 4344,
//       4 => 2174015919,
//       5 => 8630524461,
//     ];

//     // 🔹 Hapus data lama biar tidak dobel
//     DB::table('data_bulanan_koperasi')
//       ->where('koperasi_id', $koperasiId)
//       ->whereIn('periode_id', array_filter([
//         $periodeSekarang->id,
//         optional($periodeTahunLalu)->id,
//       ]))
//       ->delete();

//     $insert = [];

//     // INSERT BULAN INI
//     foreach ($bulanIni as $dataBulananId => $nilai) {
//       $insert[] = [
//         'periode_id'       => $periodeSekarang->id,
//         'koperasi_id'      => $koperasiId,
//         'data_bulanan_id'  => $dataBulananId,
//         'nilai'            => $nilai,
//         'created_at'       => now(),
//         'updated_at'       => now(),
//       ];
//     }

//     // INSERT TAHUN LALU
//     if ($periodeTahunLalu) {
//       foreach ($tahunLalu as $dataBulananId => $nilai) {
//         $insert[] = [
//           'periode_id'       => $periodeTahunLalu->id,
//           'koperasi_id'      => $koperasiId,
//           'data_bulanan_id'  => $dataBulananId,
//           'nilai'            => $nilai,
//           'created_at'       => now(),
//           'updated_at'       => now(),
//         ];
//       }
//     }

//     DB::table('data_bulanan_koperasi')->insert($insert);
//   }
// }
namespace Database\Seeders;

use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataBulananKoperasiSeeder extends Seeder
{
  public function run()
  {
    // 1. SETUP PERIODE (AMBIL 24 BULAN KEDEPAN)
    // Pastikan Anda sudah menjalankan seeder Periode untuk tahun 2024 & 2025
    $startYear = 2024;

    // Ambil 24 periode berurut dimulai dari tahun startYear
    $periodes = Periode::where('tahun', '>=', $startYear)
      ->orderBy('tahun', 'asc')
      ->orderBy('bulan', 'asc')
      ->limit(24) // Batasi hanya 24 bulan
      ->get();

    if ($periodes->count() < 24) {
      $this->command->warn("Peringatan: Hanya ditemukan " . $periodes->count() . " periode. Sebaiknya siapkan data periode untuk 2 tahun (24 bulan) di database agar hasil maksimal.");
    }

    // 2. DATA BASELINE (Titik Awal)
    $baseNilai = [
      1 => 271484593,
      2 => 1728646176,
      3 => 4344,
      4 => 2468129491,
      5 => 9060821973,
      6 => 30177515,
      7 => 39854773,
      8 => 240325,
    ];

    $koperasiIds = [1, 2, 3];

    // 3. BERSIHKAN DATA LAMA
    DB::table('data_bulanan_koperasi')
      ->whereIn('koperasi_id', $koperasiIds)
      ->whereIn('periode_id', $periodes->pluck('id'))
      ->delete();

    // 4. MULAI LOOPING
    foreach ($koperasiIds as $koperasiId) {

      // Siapkan penampung nilai berjalan (untuk compounding keuangan)
      // Awalnya diisi dengan base nilai
      $nilaiBerjalan = $baseNilai;

      foreach ($periodes as $index => $periode) {

        $batchInsert = [];

        foreach ($baseNilai as $dataId => $baseVal) {

          if ($dataId == 3) {
            // --- LOGIKA ANGGOTA (ID 3) ---
            // Tetap di range 105% - 140% dari BASELINE AWAL
            // Agar tidak meledak angkanya jika dikali terus menerus selama 24 bulan
            $valBulanLalu = $nilaiBerjalan[$dataId];

            $persen = rand((1000 + ($index * 10)), (1000 + ($index * 50))) / 1000;
            $newValue = round($valBulanLalu * $persen);
          } elseif ($dataId == 1 || $dataId == 2 || $dataId == 4) {
            // --- LOGIKA PINJAMAN (ID 1 & 2) ---
            // Turun sedikit (-0.5% s/d -0.1%) per bulan

            $valBulanLalu = $nilaiBerjalan[$dataId];

            // Fluktuasi sedikit (-0.5% s/d -0.1%) per bulan
            // Agar dalam 24 bulan turun wajar, tidak terlalu ekstrem
            $persen = rand(990, 1100) / 1000;

            $newValue = round($valBulanLalu * $persen);
          } else {
            // --- LOGIKA KEUANGAN (ID 1,2,4,5) ---
            // Tumbuh Compounding (Bulan ini = Bulan Lalu + Fluktuasi)

            $valBulanLalu = $nilaiBerjalan[$dataId];

            // Fluktuasi sedikit (-0.1% s/d +1.5%) per bulan
            // Agar dalam 24 bulan naik wajar, tidak terlalu ekstrem
            $persen = rand(650, 1050) / 1000;

            $newValue = round($baseVal * $persen);

            // Simpan untuk perhitungan bulan berikutnya
            $nilaiBerjalan[$dataId] = $newValue;
          }

          $batchInsert[] = [
            'periode_id'      => $periode->id,
            'koperasi_id'     => $koperasiId,
            'data_bulanan_id' => $dataId,
            'nilai'           => $newValue,
            'created_at'      => now(),
            'updated_at'      => now(),
          ];
        }

        // Insert per bulan
        DB::table('data_bulanan_koperasi')->insert($batchInsert);
      }
    }

    // $this->command->info("Sukses! Data bulanan untuk 3 Koperasi selama " . $periodes->count() . " bulan berhasil dibuat.");
  }
}
