<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kecamatan extends Model {
    use HasFactory;
    protected $fillable = ['nama','kode'];

    public function users(){ return $this->hasMany(User::class); }
    public function harga(){ return $this->hasMany(HargaKomoditas::class); }
}
