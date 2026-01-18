<?php

namespace Database\Seeders;

use App\Models\SubAkun;
use App\Models\SubKewajiban;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubKewajibanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode_kewajiban' => '400', 'nama' => 'Simphari'],

            ['kode_kewajiban' => '401', 'nama' => 'Dana Sosial'],
            ['kode_kewajiban' => '401', 'nama' => 'Dana Pendidikan'],
            ['kode_kewajiban' => '401', 'nama' => 'Dana Pengurus'],

            ['kode_kewajiban' => '402', 'nama' => 'Kontribusi Pendidikan PHS'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Cadangan RAT'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Cadangan Khusus'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Cadangan Notaris'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Karyawan'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Pengembangan Gedung'],
            ['kode_kewajiban' => '402', 'nama' => 'Dana Supervisi'],

            ['kode_kewajiban' => '403', 'nama' => 'Penyisihan Pajak Bunga'],
            ['kode_kewajiban' => '403', 'nama' => 'Penyisihan Pajak Badan'],
            ['kode_kewajiban' => '403', 'nama' => 'Hutang PPH 4 (2)'],
            ['kode_kewajiban' => '403', 'nama' => 'PPH 4 (2) Di Bayar Di Muka'],

            ['kode_kewajiban' => '404', 'nama' => 'Titipan'],
            ['kode_kewajiban' => '404', 'nama' => 'Pendapatan Dibayar Dimuka'],
            ['kode_kewajiban' => '404', 'nama' => 'Simpanan Wajib Pinjam (Bunga SS)'],
            ['kode_kewajiban' => '404', 'nama' => 'Simpanan Alih Deviden'],

            ['kode_kewajiban' => '410', 'nama' => 'Sisuka Anggota'],
            ['kode_kewajiban' => '410', 'nama' => 'Simata'],
            ['kode_kewajiban' => '410', 'nama' => 'Sidara'],
            ['kode_kewajiban' => '410', 'nama' => 'Simpanan Swakarsa'],
        ];

        foreach ($akunList as $akun) {
            SubAkun::insert([
                'kode_akun' => $akun['kode_kewajiban'],
                'nama' => $akun['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
