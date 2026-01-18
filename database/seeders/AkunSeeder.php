<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AkunSeeder extends Seeder
{
  public function run()
  {
    $akunList = [
      // Aktiva Lancar
      ['kode' => '111', 'nama' => 'Kas dan Setara Kas'],
      ['kode' => '112', 'nama' => 'Piutang'],

      // Aktiva Tidak Lancar
      ['kode' => '121', 'nama' => 'Properti Investasi'],
      ['kode' => '122', 'nama' => 'Penyertaan'],

      // Aktiva Tetap
      ['kode' => '131', 'nama' => 'Harga Perolehan Aset'],
      ['kode' => '132', 'nama' => 'Akm Peny.'],
      ['kode' => '133', 'nama' => 'Aset Lain-lain'],

      // Kewajiban Jangka Pendek
      ['kode' => '211', 'nama' => 'Simpanan/Tabungan Anggota'],
      ['kode' => '212', 'nama' => 'Dana Pembagian SHU'],
      ['kode' => '213', 'nama' => 'Dana Pembangunan'],
      ['kode' => '214', 'nama' => 'Hutang SPD'],
      ['kode' => '215', 'nama' => 'Biaya yang Masih Harus Dibayar'],

      // Kewajiban Jangka Panjang
      ['kode' => '221', 'nama' => 'Tabungan SISUKA'],
      ['kode' => '222', 'nama' => 'Tabungan SISWA'],
      ['kode' => '223', 'nama' => 'Tabungan Kepengurusan'],

      // Ekuitas
      ['kode' => '311', 'nama' => 'Simpanan Pokok'],
      ['kode' => '312', 'nama' => 'Simpanan Wajib'],
      ['kode' => '313', 'nama' => 'Modal Hibah'],
      ['kode' => '314', 'nama' => 'Modal Donasi'],
      ['kode' => '315', 'nama' => 'Dana Cadangan Khusus'],
      ['kode' => '316', 'nama' => 'Dana Cadangan Koperasi'],
      ['kode' => '317', 'nama' => 'Dana Cadangan Resiko'],
      ['kode' => '318', 'nama' => 'Dana Cadangan RAT'],
      ['kode' => '319', 'nama' => 'Surplus Hasil Usaha'],
    ];

    foreach ($akunList as $akun) {
      Akun::insert([
        'kode' => $akun['kode'],
        'nama' => $akun['nama'],
        'created_at' => now(),
        'updated_at' => now(),
      ]);
    }
  }
}
