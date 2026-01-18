<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBulananKoperasi extends Model
{
    protected $table = 'data_bulanan_koperasi';

    protected $guarded = [];

    public function koperasi()
    {
        return $this->belongsTo(Koperasi::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function dataBulanan()
    {
        return $this->belongsTo(DataBulanan::class, 'data_bulanan_id');
    }
}
