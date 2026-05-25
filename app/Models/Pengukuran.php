<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengukuran extends Model
{
    protected $table = 'pengukuran';

    protected $guarded = [];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}