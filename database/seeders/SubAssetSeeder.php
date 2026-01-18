<?php

namespace Database\Seeders;

use App\Models\SubAkun;
use App\Models\SubAsset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akunList = [
            ['kode_asset' => '100', 'nama' => 'Kas'],
            ['kode_asset' => '100', 'nama' => 'UOB'],
            ['kode_asset' => '100', 'nama' => 'Bank BRI'],
            ['kode_asset' => '100', 'nama' => 'BNI'],
            ['kode_asset' => '100', 'nama' => 'Mandiri'],
            ['kode_asset' => '100', 'nama' => 'Mandiri Taspen'],
            ['kode_asset' => '100', 'nama' => 'Giro BNI'],
            ['kode_asset' => '100', 'nama' => 'Giro UOB'],
            ['kode_asset' => '100', 'nama' => 'Sibuhar PHS'],
            ['kode_asset' => '100', 'nama' => 'Deposito UOB'],
            ['kode_asset' => '100', 'nama' => 'Deposito Mandiri Taspen 2'],
            ['kode_asset' => '100', 'nama' => 'Deposito Mandiri Taspen'],
            ['kode_asset' => '100', 'nama' => 'Deposito BNI'],
            ['kode_asset' => '100', 'nama' => 'Deposito Mandiri'],
            ['kode_asset' => '100', 'nama' => 'Deposito Payment CUBIZ'],

            ['kode_asset' => '150', 'nama' => 'Pinjaman Anggota'],
            ['kode_asset' => '150', 'nama' => 'Pinjaman Cepat'],
            ['kode_asset' => '150', 'nama' => 'Pinjaman Sepatu/ Hp/ Kacamata/ Sepeda'],

            ['kode_asset' => '200', 'nama' => 'Simpanan Pokok PHS'],
            ['kode_asset' => '200', 'nama' => 'Simpanan Wajib PHS'],
            ['kode_asset' => '200', 'nama' => 'Simpanan Swakarsa PHS'],
            ['kode_asset' => '200', 'nama' => 'Simpanan Stabilisasi PHS'],
            ['kode_asset' => '200', 'nama' => 'Sisuka PHS'],
            ['kode_asset' => '200', 'nama' => 'Tarema PHS'],
            ['kode_asset' => '200', 'nama' => 'Investasi Saham Inkopdit'],
            ['kode_asset' => '200', 'nama' => 'Penyertaan Daperma Inkopdit'],

            ['kode_asset' => '202', 'nama' => 'Persediaan Tanah Kaplingan'],
            ['kode_asset' => '202', 'nama' => 'Properti Investasi'],

            ['kode_asset' => '220', 'nama' => 'Investasi'],

            ['kode_asset' => '301', 'nama' => 'Aktiva Gedung+Tanah'],
            ['kode_asset' => '301', 'nama' => 'Tanah'],
            ['kode_asset' => '301', 'nama' => 'Kendaraan'],
            ['kode_asset' => '301', 'nama' => 'Perlengkapan'],

            ['kode_asset' => '310', 'nama' => 'Penyusustan Gedung', 'is_negative' => true],
            ['kode_asset' => '310', 'nama' => 'Penyusustan Kendaraan', 'is_negative' => true],
            ['kode_asset' => '310', 'nama' => 'Penyusustan Perlengkapan Kantor', 'is_negative' => true],
        ];

        foreach ($akunList as $akun) {
            SubAkun::insert([
                'kode_akun' => $akun['kode_asset'],
                'nama' => $akun['nama'],
                // 'is_negative' => $akun['is_negative'] ?? false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
