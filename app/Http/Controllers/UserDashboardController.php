<?php

namespace App\Http\Controllers;

use App\Models\HargaKomoditas;
use App\Models\Komoditas;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class UserDashboardController extends Controller
{
public function index()
{
    $userId = auth()->id();

    /*
    |--------------------------------------------------------------------------
    | INPUT HARI INI
    |--------------------------------------------------------------------------
    */
    $inputHariIni = HargaKomoditas::where('user_id', $userId)
        ->whereDate('tanggal', Carbon::today())
        ->count();


    /*
    |--------------------------------------------------------------------------
    | INFLASI BULAN INI (MoM)
    |--------------------------------------------------------------------------
    */
    $dataBulanan = HargaKomoditas::where('user_id', $userId)
        ->select(
            DB::raw("DATE_FORMAT(tanggal,'%Y-%m') as bulan"),
            DB::raw("AVG(harga) as rata_harga")
        )
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    $inflasiBulanIni = 0;

    if ($dataBulanan->count() >= 2) {

        $last  = $dataBulanan->last();
        $prev  = $dataBulanan[$dataBulanan->count() - 2];

        if ($prev->rata_harga > 0) {
            $inflasiBulanIni = round(
                (($last->rata_harga - $prev->rata_harga) / $prev->rata_harga) * 100,
                2
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | GRAFIK INFLASI 30 HARI TERAKHIR
    |--------------------------------------------------------------------------
    */
    $startDate = Carbon::now()->subDays(29);
    $endDate   = Carbon::now();

    $rawData = HargaKomoditas::where('user_id', $userId)
        ->whereBetween('tanggal', [$startDate, $endDate])
        ->select(
            DB::raw("DATE(tanggal) as hari"),
            DB::raw("AVG(harga) as rata_harga")
        )
        ->groupBy('hari')
        ->orderBy('hari')
        ->get()
        ->keyBy('hari');

    $labels = [];
    $inflasiHarian = [];
    $previousHarga = null;

    for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {

        $hari = $date->format('Y-m-d');
        $labels[] = $date->format('d M');

        if (isset($rawData[$hari])) {

            $currentHarga = $rawData[$hari]->rata_harga;

            if ($previousHarga !== null && $previousHarga > 0) {
                $inflasi = (($currentHarga - $previousHarga) / $previousHarga) * 100;
                $inflasiHarian[] = round($inflasi, 2);
            } else {
                $inflasiHarian[] = 0;
            }

            $previousHarga = $currentHarga;

        } else {
            $inflasiHarian[] = 0;
        }
    }

    return view('dashboard.user', compact(
        'inputHariIni',
        'inflasiBulanIni',
        'labels',
        'inflasiHarian'
    ));
}
}
