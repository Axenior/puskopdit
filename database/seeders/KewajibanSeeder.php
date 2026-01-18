<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Kewajiban;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KewajibanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode' => '400', 'nama' => 'Simphari / Tabungan Anggota', 'kategori' => 'Kewajiban Jangka Pendek'],
            ['kode' => '401', 'nama' => 'Dana Pembagian SHU', 'kategori' => 'Kewajiban Jangka Pendek'],
            ['kode' => '402', 'nama' => 'Dana Cadangan Khusus Lainnya', 'kategori' => 'Kewajiban Jangka Pendek'],
            ['kode' => '403', 'nama' => 'Biaya Masih Harus Dibayar', 'kategori' => 'Kewajiban Jangka Pendek'],
            ['kode' => '404', 'nama' => 'Simpanan Wajib Pinjam', 'kategori' => 'Kewajiban Jangka Pendek'],
            ['kode' => '405', 'nama' => 'Pinjaman Pihak Luar', 'kategori' => 'Kewajiban Jangka Pendek'],

            ['kode' => '410', 'nama' => 'Kewajiban Jangka Panjang', 'kategori' => 'Kewajiban Jangka Panjang'],
        ];

        foreach ($akunList as $akun) {
            Akun::insert([
                'kode' => $akun['kode'],
                'nama' => $akun['nama'],
                'kategori' => $akun['kategori'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
