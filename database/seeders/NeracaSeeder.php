<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Periode;
use Illuminate\Support\Carbon;

class NeracaSeeder extends Seeder
{
  // public function run(): void
  // {
  //   $koperasiId = 1;

  //   // Ambil periode TERBARU (bulan ini)
  //   $periodeSekarang = Periode::orderBy('tahun', 'desc')
  //     ->orderBy('bulan', 'desc')
  //     ->first();

  //   if (! $periodeSekarang) {
  //     $this->command->error('Periode belum tersedia. Jalankan PeriodeSeeder.');
  //     return;
  //   }

  //   // Ambil periode bulan sama tahun lalu
  //   $periodeTahunLalu = Periode::where('tahun', $periodeSekarang->tahun - 1)
  //     ->where('bulan', $periodeSekarang->bulan)
  //     ->first();

  //   // ===============================
  //   // NILAI TETAP UNTUK BULAN INI
  //   // ===============================
  //   $nilai = [
  //     // 1–? ASSET LANCAR
  //     56513750,      // 1 Kas
  //     0,             // 2 UOB
  //     983721415,     // 3 Bank BRI
  //     2153586773,    // 4 BNI
  //     8819558763,    // 5 Mandiri
  //     235801625,     // 6 Mandiri Taspen
  //     0,             // 7 Giro BNI
  //     0,             // 8 Giro UOB
  //     1250602350,    // 9 Sibuhar PHS
  //     0,             // 10 Deposito UOB
  //     8000000000,    // 11 Deposito Mandiri Taspen 2
  //     0,             // 12 Deposito Mandiri Taspen
  //     12000000000,   // 13 Deposito BNI
  //     3000000000,    // 14 Deposito Mandiri
  //     131110349,     // 15 Deposito Payment CUBIZ
  //     61525274646,   // 16 Pinjaman Anggota
  //     2663961777,    // 17 Pinjaman Cepat
  //     179173301,     // 18 Pinjaman barang (Sepatu/HP/etc)

  //     // ASSET TIDAK LANCAR
  //     5000000,       // 19 Simpanan Pokok PHS
  //     366900000,     // 20 Simpanan Wajib PHS
  //     252173765,     // 21 Simpanan Swakarsa PHS
  //     428162769,     // 22 Simpanan Stabilisasi PHS
  //     900000000,     // 23 Sisuka PHS
  //     28071750,      // 24 Tarema PHS
  //     50000000,      // 25 Investasi Saham Inkopdit
  //     0,             // 26 Penyertaan Daperma Inkopdit

  //     // Properti Investasi
  //     564815929,     // 27 Persediaan Tanah Kaplingan
  //     267200000,     // 28 Properti Investasi

  //     // Aset Tidak Lancar Lainnya
  //     5427393708,    // 29 Investasi Lainnya

  //     // Asset Tetap (Biaya Perolehan)
  //     5286721690,    // 30 Gedung + Tanah
  //     1250960000,    // 31 Tanah
  //     299325000,     // 32 Kendaraan
  //     550080650,     // 33 Perlengkapan

  //     // Akumulasi Penyusutan
  //     -1532457518,    // 34 Akum. Gedung
  //     -129586669,     // 35 Akum. Kendaraan
  //     -426042689,     // 36 Akum. Perlengkapan

  //     // --- KEWAJIBAN JANGKA PENDEK ---
  //     20891308732,   // 37 Simphari / Tabungan Anggota
  //     96889977,      // 38 Dana Sosial
  //     444248870,     // 39 Dana Pendidikan
  //     350897800,     // 40 Dana Pengurus
  //     67405163,      // 41 Kontribusi Pendidikan PHS
  //     1329967325,    // 42 Dana Cadangan RAT
  //     1718138332,    // 43 Dana Cadangan Khusus
  //     172815000,     // 44 Dana Cadangan Notaris
  //     268145293,     // 45 Dana Karyawan
  //     1509900765,    // 46 Dana Pengembangan Gedung
  //     487862040,     // 47 Dana Supervisi

  //     58505350,      // 48 Penyisihan Pajak Bunga
  //     33947500,      // 49 Penyisihan Pajak Badan
  //     3600269,       // 50 Hutang PPH 4(2)
  //     900000,        // 51 PPH 4(2) Dibayar Dimuka

  //     614650562,     // 52 Titipan
  //     9000000,       // 53 Pendapatan Dibayar Dimuka
  //     1169045284,    // 54 Simpanan Wajib Pinjam (Bunga SS)
  //     1517440743,    // 55 Simpanan Alih Deviden

  //     // KEWAJIBAN JANGKA PANJANG
  //     16031500000,   // 56 Sisuka Anggota
  //     3427518855,    // 57 Simata
  //     7110880000,    // 58 Sidara
  //     35192061170,   // 59 Simpanan Swakarsa

  //     // EKUITAS
  //     481400000,     // 60 Simpanan Pokok
  //     10307039100,   // 61 Simpanan Wajib
  //     22960000,      // 62 Hadiah
  //     5661580793,    // 63 Dana Cadangan Koperasi
  //     5185506312,    // 64 Dana Cadangan Resiko
  //     0,             // 65 Laba Tahun Lalu
  //     422907899,     // 66 SHU Tahun Berjalan
  //   ];

  //   // ===============================
  //   // NILAI TAHUN LALU (AUTO)
  //   // ===============================
  //   $nilaiTahunLalu = array_map(
  //     fn($v) => intval($v * (0.85 + rand(0, 15) / 100)),
  //     $nilai
  //   );

  //   // Hapus data lama agar tidak dobel
  //   DB::table('neraca')
  //     ->where('koperasi_id', $koperasiId)
  //     ->whereIn('periode_id', array_filter([
  //       $periodeSekarang->id,
  //       optional($periodeTahunLalu)->id,
  //     ]))
  //     ->delete();

  //   $insert = [];

  //   // INSERT BULAN INI (NILAI TETAP)
  //   foreach ($nilai as $i => $v) {
  //     $insert[] = [
  //       'koperasi_id' => $koperasiId,
  //       'periode_id'  => $periodeSekarang->id,
  //       'sub_akun_id' => $i + 1,
  //       'nilai'       => $v,
  //       'created_at'  => now(),
  //       'updated_at'  => now(),
  //     ];
  //   }

  //   // INSERT TAHUN LALU (AUTO)
  //   if ($periodeTahunLalu) {
  //     foreach ($nilaiTahunLalu as $i => $v) {
  //       $insert[] = [
  //         'koperasi_id' => $koperasiId,
  //         'periode_id'  => $periodeTahunLalu->id,
  //         'sub_akun_id' => $i + 1,
  //         'nilai'       => $v,
  //         'created_at'  => now(),
  //         'updated_at'  => now(),
  //       ];
  //     }
  //   }

  //   DB::table('neraca')->insert($insert);
  // }

  public function run()
  {
    // 1. AMBIL ID SUB AKUN YANG VALID
    $validSubAkunIds = DB::table('sub_akun')->orderBy('id', 'asc')->pluck('id')->toArray();

    if (empty($validSubAkunIds)) {
      $this->command->error("Tabel 'sub_akun' KOSONG! Harap jalankan seeder sub_akun.");
      return;
    }

    $koperasiIds = [1, 2, 3];

    // 2. TEMPLATE DATA DASAR (Hanya sebagai acuan)
    $masterBaseNilai = [
      // ASET LANCAR
      56513750,
      0,
      983721415,
      2153586773,
      8819558763,
      235801625,
      0,
      0,
      1250602350,
      0,
      8000000000,
      0,
      12000000000,
      3000000000,
      131110349,
      61525274646,
      2663961777,
      179173301,
      // ASET TIDAK LANCAR
      5000000,
      366900000,
      252173765,
      428162769,
      900000000,
      28071750,
      50000000,
      0,
      564815929,
      267200000,
      5427393708,
      // ASET TETAP
      5286721690,
      1250960000,
      299325000,
      550080650,
      -1532457518,
      -129586669,
      -426042689,
      // KEWAJIBAN JANGKA PENDEK
      20891308732,
      96889977,
      444248870,
      350897800,
      67405163,
      1329967325,
      1718138332,
      172815000,
      268145293,
      1509900765,
      487862040,
      58505350,
      33947500,
      3600269,
      900000,
      614650562,
      9000000,
      1169045284,
      1517440743,
      // KEWAJIBAN JANGKA PANJANG
      16031500000,
      3427518855,
      7110880000,
      35192061170,
      // EKUITAS (Non SHU)
      481400000,
      10307039100,
      22960000,
      5661580793,
      5185506312,
      0,
      // SHU (Dummy)
      0
    ];

    // Validasi
    if (count($validSubAkunIds) < count($masterBaseNilai)) {
      $this->command->warn("PERINGATAN: Jumlah Sub Akun kurang dari data nilai.");
    }

    foreach ($koperasiIds as $koperasiId) {

      // --- 🔥 LANGKAH 1: BUAT BASE NILAI UNIK UNTUK KOPERASI INI ---
      // Kita akan mengacak Master Nilai sebesar +/- 20% agar tiap koperasi beda skalanya
      $currentNilai = array_map(function ($val) {
        if ($val == 0) return 0;

        // Random multiplier antara 0.8 (80%) sampai 1.2 (120%)
        // Koperasi 1 mungkin jadi lebih kecil, Koperasi 2 jadi lebih besar
        $multiplier = rand(80, 120) / 100;

        return round($val * $multiplier);
      }, $masterBaseNilai);

      // Loop Bulan 1 s.d 24
      for ($bulan = 1; $bulan <= 24; $bulan++) {
        $totalAset = 0;
        $totalKewajiban = 0;
        $totalEkuitasNonSHU = 0;

        foreach ($currentNilai as $index => $val) {
          if ($index == 65) continue; // Skip slot SHU
          if ($val == 0 && $index != 64) continue;

          // --- 🔥 LANGKAH 2: FLUKTUASI BULANAN (Sama seperti sebelumnya) ---
          $chance = rand(1, 100);
          $isSpike = ($chance <= 10);
          $fluktuasi = 1;

          if ($index <= 35) {
            // ASET
            if ($isSpike) {
              $fluktuasi = rand(1030, 1080) / 1000; // Naik 3-8%
            } else {
              $fluktuasi = rand(1001, 1015) / 1000; // Naik 0.1-1.5%
            }
          } elseif ($index >= 36 && $index <= 58) {
            // KEWAJIBAN
            if ($isSpike) {
              if (rand(0, 1) == 0) {
                $fluktuasi = rand(950, 970) / 1000; // Turun
              } else {
                $fluktuasi = rand(1050, 1100) / 1000; // Naik
              }
            } else {
              $fluktuasi = rand(995, 1005) / 1000; // Stabil
            }
          } else {
            // EKUITAS
            if ($isSpike) {
              $fluktuasi = rand(1010, 1030) / 1000; // Naik 1-3%
            } else {
              $fluktuasi = rand(1000, 1002) / 1000; // Stabil
            }
          }

          // Update Nilai Berjalan
          $newValue = round($val * $fluktuasi);
          $currentNilai[$index] = $newValue;

          // Hitung Total
          if ($index <= 35) {
            $totalAset += $newValue;
          } elseif ($index >= 36 && $index <= 58) {
            $totalKewajiban += $newValue;
          } else {
            $totalEkuitasNonSHU += $newValue;
          }
        }

        // Hitung SHU agar Balance
        $shuCalculated = $totalAset - $totalKewajiban - $totalEkuitasNonSHU;
        $currentNilai[65] = $shuCalculated;

        // --- INSERT BATCH ---
        $batchInsert = [];
        foreach ($currentNilai as $i => $v) {
          if (isset($validSubAkunIds[$i])) {
            $realSubAkunId = $validSubAkunIds[$i];
            $batchInsert[] = [
              'koperasi_id' => $koperasiId,
              'periode_id'  => $bulan,
              'sub_akun_id' => $realSubAkunId,
              'nilai'       => $v,
              'created_at'  => now(),
              'updated_at'  => now(),
            ];
          }
        }

        if (!empty($batchInsert)) {
          DB::table('neraca')->insert($batchInsert);
        }
      }
    }
  }
}
