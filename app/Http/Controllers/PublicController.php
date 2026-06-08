<?php

namespace App\Http\Controllers;

use App\Models\HargaKomoditas;
use App\Models\Komoditas;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PublicController extends Controller
{
    public function index()
    {
        // =============================
        // LIST KOMODITAS UNTUK FILTER
        // =============================
        $komoditasList = Komoditas::orderBy('nama')->get();

        // =============================
        // DATA GRAFIK PER KOMODITAS
        // =============================
        $chartData = [];

       foreach ($komoditasList as $komoditas) {

    $data = HargaKomoditas::where('komoditas_id', $komoditas->id)
        ->orderBy('tanggal')
        ->get();

    $chartData[$komoditas->id] = [
        'nama'    => $komoditas->nama,
        'satuan'  => $komoditas->satuan, // 🔥 ambil dari database
        'tanggal' => $data->map(function($d){
            return \Carbon\Carbon::parse($d->tanggal)->format('Y-m-d');
        })->values()->toArray(),
        'data' => $data->pluck('harga')->values()->toArray()
    ];
}

        // =============================
        // TANGGAL TERAKHIR
        // =============================
        $tanggalTerakhir = HargaKomoditas::max('tanggal');

        // =============================
        // DATA HARGA TERBARU UNTUK TABEL
        // =============================
        $komoditas = DB::table('harga_komoditas as hk')
            ->join('komoditas as k', 'k.id', '=', 'hk.komoditas_id')
            ->whereDate('hk.tanggal', $tanggalTerakhir)
            ->select(
                'k.nama',
                DB::raw('MAX(hk.harga) as tertinggi'),
                DB::raw('MIN(hk.harga) as terendah')
            )
            ->groupBy('hk.komoditas_id', 'k.nama')
            ->orderBy('k.nama')
            ->get();

        return view('home', compact(
            'komoditas',
            'tanggalTerakhir',
            'komoditasList',
            'chartData'
        ));
    }
}