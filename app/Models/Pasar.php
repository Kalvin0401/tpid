<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasar extends Model
{
        protected $table = 'pasar';

    protected $fillable = ['nama'];

    public function harga()
    {
        return $this->hasMany(HargaKomoditas::class);
    }
}
