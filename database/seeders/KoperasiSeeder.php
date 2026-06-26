<?php

namespace Database\Seeders;

use App\Models\Koperasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KoperasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $koperasi = [
            [
                'nama' => 'Koperasi Kredit Karya Jasa',
                'alamat' => 'Jl. Sudirman No. 10, Jakarta',
                'kontak' => '021-12345678',
                'email' => 'karyajasa@koperasi.id',
                'badan_hukum' => '0037/BH/KOPERINDAG/III/2005',
                'id_user' => 3,
            ],
            [
                'nama' => 'Koperasi Kredit Sejahtera',
                'alamat' => 'Jl. Merdeka No. 45, Bandung',
                'kontak' => '022-87654321',
                'email' => 'sejahtera@koperasi.id',
                'badan_hukum' => '0042/BH/KOPERINDAG/IV/2005',
                'id_user' => 4,
            ],
            [
                'nama' => 'Koperasi Kredit Bersama',
                'alamat' => 'Jl. Pahlawan No. 12, Surabaya',
                'kontak' => '031-56789012',
                'email' => 'bersama@koperasi.id',
                'badan_hukum' => '0021/BH/KOPERINDAG/I/2005',
                'id_user' => 5,
            ],
            // [
            //     'nama' => 'Koperasi Kredit Rakyat',
            //     'alamat' => 'Jl. Diponegoro No. 88, Yogyakarta',
            //     'kontak' => '0274-123456',
            //     'email' => 'rakyat@koperasi.id',
            //     'badan_hukum' => '0050/BH/KOPERINDAG/V/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Sentosa',
            //     'alamat' => 'Jl. Asia Afrika No. 22, Bandung',
            //     'kontak' => '022-33445566',
            //     'email' => 'sentosa@koperasi.id',
            //     'badan_hukum' => '0031/BH/KOPERINDAG/II/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Lestari',
            //     'alamat' => 'Jl. Gatot Subroto No. 5, Jakarta',
            //     'kontak' => '021-99887766',
            //     'email' => 'lestari@koperasi.id',
            //     'badan_hukum' => '0045/BH/KOPERINDAG/IV/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Bhakti',
            //     'alamat' => 'Jl. Ahmad Yani No. 33, Semarang',
            //     'kontak' => '024-55667788',
            //     'email' => 'bhakti@koperasi.id',
            //     'badan_hukum' => '0019/BH/KOPERINDAG/I/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Makmur',
            //     'alamat' => 'Jl. Sudirman No. 77, Medan',
            //     'kontak' => '061-12344321',
            //     'email' => 'makmur@koperasi.id',
            //     'badan_hukum' => '0039/BH/KOPERINDAG/III/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Sejahtera Abadi',
            //     'alamat' => 'Jl. Pemuda No. 19, Malang',
            //     'kontak' => '0341-112233',
            //     'email' => 'sejahteraabadi@koperasi.id',
            //     'badan_hukum' => '0025/BH/KOPERINDAG/II/2005',
            // ],
            // [
            //     'nama' => 'Koperasi Kredit Prima',
            //     'alamat' => 'Jl. Veteran No. 50, Palembang',
            //     'kontak' => '0711-556677',
            //     'email' => 'prima@koperasi.id',
            //     'badan_hukum' => '0048/BH/KOPERINDAG/V/2005',
            // ],
        ];

        Koperasi::insert($koperasi);
    }
}
