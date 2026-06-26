<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
  public function run()
  {
    User::insert([
      'name' => "Manajer",
      'email' => "manajer@gmail.com",
      'password' => bcrypt("password"),
      'role' => 'admin',
    ]);

    User::insert([
      'name' => "Staf",
      'email' => "staf@gmail.com",
      'password' => bcrypt("password"),
      'role' => 'staf',
    ]);

    User::insert([
      'name' => "Karya Jasa",
      'email' => "karyajasa@koperasi.id",
      'password' => bcrypt("password"),
      'role' => 'anggota',
    ]);

    User::insert([
      'name' => "Sejahtera",
      'email' => "sejahtera@koperasi.id",
      'password' => bcrypt("password"),
      'role' => 'anggota',
    ]);

    User::insert([
      'name' => "Bersama",
      'email' => "bersama@koperasi.id",
      'password' => bcrypt("password"),
      'role' => 'anggota',
    ]);
  }
}
