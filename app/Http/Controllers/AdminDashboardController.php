<?php

namespace App\Http\Controllers;

use App\Models\User; // <--- 1. TAMBAHKAN INI UNTUK MEMANGGIL MODEL USER
use App\Models\Kecamatan;
use App\Models\Pasar; // Tambahkan ini
use App\Models\Komoditas;
use App\Models\HargaKomoditas;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalKecamatan = Pasar::count();
        $totalKomoditas = Komoditas::count();
        $totalHarga     = HargaKomoditas::count();

        $dataBulanan = HargaKomoditas::select(
                DB::raw("DATE_FORMAT(tanggal,'%Y-%m') as bulan"),
                DB::raw("AVG(harga) as rata_harga")
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labels = [];
        $inflasiMoM = [];
        $inflasiYoY = [];
        $inflasiYtD = [];

        foreach ($dataBulanan as $i => $bulanNow) {

            $labels[] = $bulanNow->bulan;

            // ================= MoM =================
            if ($i > 0) {
                $prev = $dataBulanan[$i-1];
                $mom = $prev->rata_harga > 0
                    ? (($bulanNow->rata_harga - $prev->rata_harga) / $prev->rata_harga) * 100
                    : 0;
            } else {
                $mom = 0;
            }

            $inflasiMoM[] = round($mom, 2);

            // ================= YoY =================
            $tahunLalu = $dataBulanan->firstWhere(
                'bulan',
                Carbon::parse($bulanNow->bulan . '-01')
                    ->subYear()
                    ->format('Y-m')
            );

            $yoy = ($tahunLalu && $tahunLalu->rata_harga > 0)
                ? (($bulanNow->rata_harga - $tahunLalu->rata_harga) / $tahunLalu->rata_harga) * 100
                : 0;

            $inflasiYoY[] = round($yoy, 2);

            // ================= YtD =================
            $januari = $dataBulanan->firstWhere(
                'bulan',
                Carbon::parse($bulanNow->bulan . '-01')
                    ->startOfYear()
                    ->format('Y-m')
            );

            $ytd = ($januari && $januari->rata_harga > 0)
                ? (($bulanNow->rata_harga - $januari->rata_harga) / $januari->rata_harga) * 100
                : 0;

            $inflasiYtD[] = round($ytd, 2);
        }

        // <--- 2. TAMBAHKAN INI UNTUK MENGAMBIL DATA USER DARI DATABASE
        $users = User::orderBy('created_at', 'desc')->get();

        return view('dashboard.admin', compact(
            'totalKecamatan',
            'totalKomoditas',
            'totalHarga',
            'labels',
            'inflasiMoM',
            'inflasiYoY',
            'inflasiYtD',
            'users' // <--- 3. TAMBAHKAN INI AGAR DATA DIKIRIM KE BLADE
        ));
    }
}