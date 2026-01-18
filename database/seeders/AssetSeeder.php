<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Asset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode' => '100', 'nama' => 'Kas dan Setara Kas', 'kategori' => 'Asset Lancar'],
            ['kode' => '150', 'nama' => 'Pinjaman', 'kategori' => 'Asset Lancar'],

            ['kode' => '200', 'nama' => 'Penyertaan', 'kategori' => 'Asset Tidak Lancar'],
            ['kode' => '202', 'nama' => 'Properti Investasi', 'kategori' => 'Asset Tidak Lancar'],
            ['kode' => '220', 'nama' => 'Asset Tidak Lancar Lainnya', 'kategori' => 'Asset Tidak Lancar'],

            ['kode' => '301', 'nama' => 'Biaya Perolehan', 'kategori' => 'Asset Tetap'],
            ['kode' => '310', 'nama' => 'Akumulasi Penyusutan', 'kategori' => 'Asset Tetap'],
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
