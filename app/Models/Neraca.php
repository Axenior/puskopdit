<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neraca extends Model
{
    protected $table = 'neraca';

    protected $guarded = [
        'id',
    ];

    public function koperasi()
    {
        return $this->belongsTo(Koperasi::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function subAkun()
    {
        return $this->belongsTo(SubAkun::class, 'sub_akun_id'); // pastikan nama foreign key benar
    }


    // public function akun()
    // {
    //     return $this->belongsTo(Akun::class, 'kode_akun', 'kode');
    // }
}
