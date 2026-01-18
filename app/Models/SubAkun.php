<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubAkun extends Model
{
    protected $table = 'sub_akun';

    protected $guarded = [];

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'kode_akun', 'kode');
    }

    public function koperasi()
    {
        return $this->belongsToMany(
            Koperasi::class,
            'sub_akun_koperasi',   // nama tabel pivot
            'sub_akun_id',          // foreign key di pivot untuk sub_akun
            'koperasi_id'           // foreign key di pivot untuk koperasi
        );
    }

    public function neraca()
    {
        return $this->hasMany(Neraca::class, 'sub_akun_id');
    }

    public function subAkunKoperasi()
    {
        return $this->hasMany(SubAkunKoperasi::class);
    }
}
