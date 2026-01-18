<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Asset;
use App\Models\Kewajiban;
use App\Models\Neraca;
use App\Models\SubAsset;
use App\Models\SubKewajiban;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KoperasiSeeder::class,
            PeriodeSeeder::class,
            AssetSeeder::class,
            SubAssetSeeder::class,
            KewajibanSeeder::class,
            SubKewajibanSeeder::class,
            EkuitasSeeder::class,
            SubEkuitasSeeder::class,
            SubAkunKoperasiSeeder::class,
            DataBulananSeeder::class,
            NeracaSeeder::class,
            IndikatorSeeder::class,
            DataBulananKoperasiSeeder::class,
            // AkunSeeder::class,
        ]);
    }
}
