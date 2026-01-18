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
      'name' => "Admin",
      'email' => "admin@gmail.com",
      'password' => bcrypt("admin123"),
      'role' => 'admin',
    ]);

    User::insert([
      'name' => "Staf",
      'email' => "staf@gmail.com",
      'password' => bcrypt("staf123"),
      'role' => 'staf',
    ]);
  }
}
