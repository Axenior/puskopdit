<?php

namespace Database\Seeders;

use App\Models\SubAkun;
use App\Models\SubEkuitas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubEkuitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode_ekuitas' => '501', 'nama' => 'Simpanan Pokok'],
            ['kode_ekuitas' => '502', 'nama' => 'Simpanan Wajib'],
            ['kode_ekuitas' => '510', 'nama' => 'Hadiah'],
            ['kode_ekuitas' => '520', 'nama' => 'Dana Cadangan Koperasi (Dana Cadangan)'],
            ['kode_ekuitas' => '521', 'nama' => 'Dana Cadangan Resiko'],

            ['kode_ekuitas' => '530', 'nama' => 'Laba Tahun Lalu'],
            ['kode_ekuitas' => '530', 'nama' => 'SHU Tahun Berjalan'],
        ];

        foreach ($akunList as $akun) {
            SubAkun::insert([
                'kode_akun' => $akun['kode_ekuitas'],
                'nama' => $akun['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
