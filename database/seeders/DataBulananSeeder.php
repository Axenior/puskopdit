<?php

namespace Database\Seeders;

use App\Models\DataBulanan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataBulananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DataBulanan::insert([
            'nama' => "Kelalaian Pinjaman < 12 Bulan",
        ]);

        DataBulanan::insert([
            'nama' => "Kelalaian Pinjaman > 12 Bulan",
        ]);

        DataBulanan::insert([
            'nama' => "Anggota",
        ]);

        DataBulanan::insert([
            'nama' => "Beban Bunga",
        ]);

        DataBulanan::insert([
            'nama' => "Biaya Operasional",
        ]);
    }
}
