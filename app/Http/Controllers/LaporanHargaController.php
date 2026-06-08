<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HargaKomoditas;
use App\Models\Pasar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanHargaController extends Controller
{
    public function form()
{
    $pasars = Pasar::orderBy('nama')->get();

    return view('admin.laporan.form', compact('pasars'));
}

    public function download(Request $request)
{
    set_time_limit(120);
    ini_set('memory_limit', '512M');

    $request->validate([
        'tanggal' => 'required|date',
        'kecamatan_id' => 'required'
    ]);

    $tanggal = Carbon::parse($request->tanggal);
    $kemarin = $tanggal->copy()->subDay();

    $kecamatan = Kecamatan::findOrFail($request->kecamatan_id);

    $dataHariIni = HargaKomoditas::with('komoditas')
        ->where('kecamatan_id', $kecamatan->id)
        ->whereDate('tanggal', $tanggal)
        ->get()
        ->keyBy('komoditas_id');

    if ($dataHariIni->isEmpty()) {
        return back()->with('error', 'Data harga tidak tersedia pada tanggal tersebut.');
    }

    $dataKemarin = HargaKomoditas::with('komoditas')
        ->where('kecamatan_id', $kecamatan->id)
        ->whereDate('tanggal', $kemarin)
        ->get()
        ->keyBy('komoditas_id');

    return Pdf::loadView('admin.laporan.pdf', compact(
        'kecamatan',
        'tanggal',
        'kemarin',
        'dataHariIni',
        'dataKemarin'
    ))->download(
        'laporan-harga-'.$kecamatan->nama.'-'.$tanggal->format('Y-m-d').'.pdf'
    );
}

public function downloadPdf(Request $request)
{
    $pasarId = $request->pasar_id;
    $tanggal = $request->tanggal;

    $data = HargaKomoditas::where('pasar_id', $pasarId)
                ->whereDate('tanggal', $tanggal)
                ->get();

    // generate PDF di sini
}


}
