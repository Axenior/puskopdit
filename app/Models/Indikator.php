<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indikator extends Model
{
    protected $table = 'indikator';
    protected $guarded = [];

    protected $casts = [
        'formula' => 'array', // ⬅️ INI KUNCI UTAMA
        'deskripsi' => 'array',
    ];

    // Relationship ke indikator_variables
    // public function variables()
    // {
    //     return $this->hasMany(IndikatorVariable::class, 'indikator_id');
    // }
}
