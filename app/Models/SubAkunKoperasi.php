<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubAkunKoperasi extends Model
{
    protected $table = 'sub_akun_koperasi';

    protected $guarded = [];

    public function subAkun()
    {
        return $this->belongsTo(SubAkun::class);
    }
}
