<?php

namespace Database\Seeders;

use App\Models\Koperasi;
use App\Models\SubAkun;
use App\Models\SubAkunKoperasi;
use Illuminate\Database\Seeder;

class SubAkunKoperasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $koperasi = Koperasi::all();
        $subAkun = SubAkun::all();

        foreach ($koperasi as $kop) {
            foreach ($subAkun as $sub) {
                SubAkunKoperasi::insert([
                    'koperasi_id' => $kop->id,
                    'sub_akun_id' => $sub->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            };
        };
    }
}
