<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $guarded = [];

    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }
}
