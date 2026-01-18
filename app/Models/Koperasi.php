<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koperasi extends Model
{
  protected $table = 'koperasi';

  protected $guarded = [
    'id',
  ];

  // Koperasi.php
  public function neraca()
  {
    return $this->hasMany(Neraca::class);
  }

  public function neracaTahunLalu()
  {
    return $this->hasMany(Neraca::class);
  }

  public function dataBulananKoperasi()
  {
    return $this->hasMany(DataBulananKoperasi::class);
  }

  public function dataBulananKoperasiTahunLalu()
  {
    return $this->hasMany(DataBulananKoperasi::class);
  }

  public function dataBulanan()
  {
    return $this->belongsToMany(
      DataBulanan::class,
      'data_bulanan_koperasi',
      'koperasi_id',
      'data_bulanan_id'
    );
  }

  public function subAkun()
  {
    return $this->belongsToMany(
      SubAkun::class,
      'sub_akun_koperasi',
      'koperasi_id',
      'sub_akun_id'
    );
  }
}
