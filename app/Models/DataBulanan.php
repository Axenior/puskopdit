<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBulanan extends Model
{
    protected $table = 'data_bulanan';

    protected $guarded = [];

    public function koperasi()
    {
        return $this->belongsToMany(
            Koperasi::class,
            'data_bulanan_koperasi',   // nama tabel pivot
            'data_bulanan_id',          // foreign key di pivot untuk sub_akun
            'koperasi_id'           // foreign key di pivot untuk koperasi
        );
    }
}
