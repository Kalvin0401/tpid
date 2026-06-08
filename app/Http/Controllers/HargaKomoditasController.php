<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HargaKomoditas;
use App\Models\Komoditas;
use App\Models\Pasar;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;

class HargaKomoditasController extends Controller
{
    public function index(Request $request)
{
    $komoditas = Komoditas::orderBy('nama')->get();
    $pasarList = Pasar::orderBy('nama')->get();

    $query = HargaKomoditas::with(['komoditas','pasar','user']);

    // 🔵 Jika petugas → hanya lihat data sendiri
    if (auth()->user()->role == 'user') {
        $query->where('user_id', auth()->id());
    }

    // ======================
    // FILTER
    // ======================

    // Filter tanggal
    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // Filter bulan
    if ($request->filled('bulan')) {
        $query->whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$request->bulan]);
    }

    // Filter pasar
    if ($request->filled('pasar_id')) {
        $query->where('pasar_id', $request->pasar_id);
    }

    // Search komoditas
    if ($request->filled('search')) {
        $query->whereHas('komoditas', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%');
        });
    }

    $data = $query->latest()->paginate(10);

    // 🔵 Pisahkan view admin & user
    if (auth()->user()->role == 'admin') {
        return view('admin.harga.index', compact('data','komoditas','pasarList'));
    }

    return view('harga.index', compact('data','komoditas','pasarList'));
}

   public function create(Request $request)
{
    $komoditas = Komoditas::orderBy('nama')->get();
    $pasar     = Pasar::orderBy('nama')->get();

    $pasar_id = $request->pasar_id;
    $tanggal  = $request->tanggal ?? now()->toDateString();

    $hargaHariIni = [];
    $hargaKemarin = [];

    if ($pasar_id) {

        // 🔵 Ambil harga hari ini
        $dataHariIni = HargaKomoditas::where('pasar_id', $pasar_id)
            ->whereDate('tanggal', $tanggal)
            ->where('user_id', auth()->id())
            ->get();

        foreach ($dataHariIni as $h) {
            $hargaHariIni[$h->komoditas_id] = $h->harga;
        }

        // 🔵 Ambil harga kemarin
        $dataKemarin = HargaKomoditas::where('pasar_id', $pasar_id)
            ->whereDate('tanggal', now()->parse($tanggal)->subDay())
            ->get();

        foreach ($dataKemarin as $h) {
            $hargaKemarin[$h->komoditas_id] = $h->harga;
        }
    }

    $semuaSudahInput = false;

if ($pasar_id) {
    $totalKomoditas = $komoditas->count();
    $totalSudahInput = count($hargaHariIni);

    if ($totalKomoditas > 0 && $totalKomoditas == $totalSudahInput) {
        $semuaSudahInput = true;
    }
}

    return view('harga.create', compact(
        'komoditas',
        'pasar',
        'hargaHariIni',
        'hargaKemarin',
        'pasar_id',
        'tanggal',
        'semuaSudahInput'
    ));
}

    public function store(Request $request)
    {
        foreach ($request->harga as $komoditas_id => $harga) {

            if ($harga != null) {

                HargaKomoditas::create([
                    'komoditas_id' => $komoditas_id,
                    'pasar_id'     => $request->pasar_id,
                    'tanggal'      => $request->tanggal,
                    'harga'        => $harga,
                    'user_id'      => auth()->id(),
                ]);
            }
        }

        return back()->with('success','Data berhasil disimpan');
    }

    public function downloadPdf(Request $request)
{
    $tanggal  = $request->tanggal;
    $pasar_id = $request->pasar_id;

    $pasar = Pasar::find($pasar_id);

    $data = HargaKomoditas::with('komoditas')
        ->where('pasar_id', $pasar_id)
        ->whereDate('tanggal', $tanggal)
        ->orderBy('komoditas_id')
        ->get();

    $dataKemarin = HargaKomoditas::where('pasar_id', $pasar_id)
        ->whereDate('tanggal', \Carbon\Carbon::parse($tanggal)->subDay())
        ->get()
        ->keyBy('komoditas_id');

    $pdf = Pdf::loadView('harga.pdf', compact(
        'data',
        'pasar',
        'tanggal',
        'dataKemarin'
    ))->setPaper('A4', 'portrait');

    return $pdf->download('Laporan_Harga_'.$tanggal.'.pdf');
}

public function formExport()
{
    return view('admin.harga.export');
}

public function exportBulanan(Request $request)
{
    $request->validate([
        'bulan' => 'required',
        'pasar_id' => 'required'
    ]);

    $bulan = $request->bulan;
    $pasar_id = $request->pasar_id;

    $pasar = Pasar::findOrFail($pasar_id);

    // 🔵 KOMODITAS WAJIB (NAMA SAJA)
    $komoditasWajib = [
        'Daging Sapi Paha Belakang',
        'Bawang Putih Kating',
        'Cabai Merah Keriting',
        'Ikan Kembung',
        'Ikan Tongkol',
        'Cabai Rawit Merah',
        'Cabai Rawit Hijau',
        'Telur Ayam Ras',
        'Minyak Goreng Curah',
        'Tomat',
        'Beras Lokal Kabupaten Kerinci (Khusus)',
        'Bawang Merah',
        'Gula Pasir Kemasan',
        'Minyakita'
    ];

    // 🔵 Ambil komoditas berdasarkan nama
    $komoditasList = Komoditas::whereIn('nama', $komoditasWajib)
        ->orderByRaw("FIELD(nama, '" . implode("','", $komoditasWajib) . "')")
        ->get();

    // 🔵 Ambil data harga sesuai bulan & pasar
    $data = HargaKomoditas::with('komoditas')
        ->where('pasar_id', $pasar_id)
        ->whereRaw("DATE_FORMAT(tanggal,'%Y-%m') = ?", [$bulan])
        ->whereIn('komoditas_id', $komoditasList->pluck('id'))
        ->orderBy('tanggal')
        ->get();

    if ($data->isEmpty()) {
        return back()->with('error', 'Data bulan tersebut belum tersedia.');
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Rekap Harga');

    // HEADER
    $sheet->setCellValue('A1', 'Tanggal');

    $column = 'B';
    foreach ($komoditasList as $komoditas) {
        $sheet->setCellValue(
            $column . '1',
            $komoditas->nama . ' (' . $komoditas->satuan . ')'
        );
        $column++;
    }

    // Ambil tanggal unik
    $tanggalList = $data->pluck('tanggal')
        ->map(fn($tgl) => Carbon::parse($tgl)->format('Y-m-d'))
        ->unique()
        ->sort()
        ->values();

    $row = 2;

    foreach ($tanggalList as $tanggal) {

        $sheet->setCellValue('A' . $row, Carbon::parse($tanggal)->format('d'));

        $column = 'B';

        foreach ($komoditasList as $komoditas) {

            $harga = $data->first(function($item) use ($tanggal, $komoditas) {
                return Carbon::parse($item->tanggal)->format('Y-m-d') == $tanggal
                    && $item->komoditas_id == $komoditas->id;
            });

            $sheet->setCellValue($column . $row, $harga->harga ?? null);

            $column++;
        }

        $row++;
    }

    $lastRow = $row - 1;

    // ================= CHART =================
    $dataSeriesLabels = [];
    $dataSeriesValues = [];

    $column = 'B';

    foreach ($komoditasList as $komoditas) {

        $dataSeriesLabels[] = new DataSeriesValues(
            'String',
            "'Rekap Harga'!$column$1",
            null,
            1
        );

        $dataSeriesValues[] = new DataSeriesValues(
            'Number',
            "'Rekap Harga'!$column$2:$column$lastRow",
            null,
            $lastRow - 1
        );

        $column++;
    }

    $xAxisTickValues = [
        new DataSeriesValues(
            'String',
            "'Rekap Harga'!A2:A$lastRow",
            null,
            $lastRow - 1
        )
    ];

    $series = new DataSeries(
        DataSeries::TYPE_LINECHART,
        DataSeries::GROUPING_STANDARD,
        range(0, count($dataSeriesValues) - 1),
        $dataSeriesLabels,
        $xAxisTickValues,
        $dataSeriesValues
    );

    $plotArea = new PlotArea(null, [$series]);
    $legend = new Legend(Legend::POSITION_BOTTOM, null, false);

    $title = new Title(
        'Grafik Harga - ' . $pasar->nama . ' (' .
        Carbon::parse($bulan)->translatedFormat('F Y') . ')'
    );

    $chart = new Chart('chart1', $title, $legend, $plotArea);

    $chart->setTopLeftPosition("A" . ($lastRow + 3));
    $chart->setBottomRightPosition("N" . ($lastRow + 20));

    $sheet->addChart($chart);

    $fileName = "REKAP_HARGA_{$pasar->nama}_$bulan.xlsx";
    $filePath = storage_path("app/public/" . $fileName);

    $writer = new Xlsx($spreadsheet);
    $writer->setIncludeCharts(true);
    $writer->save($filePath);

    return response()->download($filePath)->deleteFileAfterSend(true);
}
}