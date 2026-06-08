<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Kecamatan;
use App\Models\Komoditas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder {
    public function run(){
        $kec = ['Siulak','Kayu Aro','Gunung Kerinci','Danau Kerinci'];
        foreach ($kec as $k) {
    Kecamatan::firstOrCreate(['nama' => $k]);
}


        $kom = [
            ['nama'=>'Beras','satuan'=>'kg'],
            ['nama'=>'Cabai','satuan'=>'kg'],
            ['nama'=>'Bawang Merah','satuan'=>'kg'],
            ['nama'=>'Minyak Goreng','satuan'=>'liter']
        ];
        foreach($kom as $k) Komoditas::create($k);

        // admin user
        User::create([
            'name'=>'Admin TPID',
            'email'=>'admin@tpid.local',
            'password'=>Hash::make('password'),
            'kecamatan_id'=>Kecamatan::first()->id
        ]);
    }
}
