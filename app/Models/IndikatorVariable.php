<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndikatorVariable extends Model
{
    protected $table = 'indikator_variables';

    public function indikator()
    {
        return $this->belongsTo(Indikator::class, 'indikator_id');
    }
}
