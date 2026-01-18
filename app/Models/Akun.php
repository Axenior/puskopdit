<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
  protected $table = 'akun';
  protected $primaryKey = 'kode'; // karena primary key-nya 'kode'
  public $incrementing = false; // karena tipe-nya string, bukan integer
  protected $keyType = 'string'; // Laravel perlu tahu ini string

  protected $guarded = [];

  public function subAkun()
  {
    return $this->hasMany(SubAkun::class, 'kode_akun', 'kode');
  }
}
