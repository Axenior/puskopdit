<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Ekuitas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EkuitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode' => '501', 'nama' => 'Simpanan Pokok', 'kategori' => 'Ekuitas'],
            ['kode' => '502', 'nama' => 'Simpanan Wajib', 'kategori' => 'Ekuitas'],
            ['kode' => '510', 'nama' => 'Hadiah', 'kategori' => 'Ekuitas'],
            ['kode' => '520', 'nama' => 'Dana Cadangan Koperasi', 'kategori' => 'Ekuitas'],
            ['kode' => '521', 'nama' => 'Dana Cadangan Resiko', 'kategori' => 'Ekuitas'],

            ['kode' => '530', 'nama' => 'Ekuitas', 'kategori' => 'Ekuitas'],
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
