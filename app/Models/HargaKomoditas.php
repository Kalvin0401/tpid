<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaKomoditas extends Model
{
    protected $table = 'harga_komoditas';

    protected $fillable = [
        'user_id',
        'komoditas_id',
        'pasar_id',
        'tanggal',
        'harga',
        'keterangan'
    ];

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class);
    }

    public function pasar()
    {
        return $this->belongsTo(Pasar::class);
    }
public function user()
{
    return $this->belongsTo(User::class);
}

}