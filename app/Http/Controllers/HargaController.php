<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\HargaKomoditas;
use App\Models\Komoditas;
use App\Models\Kecamatan;
use PDF; // from barryvdh
use Carbon\Carbon;

class HargaController extends Controller
{
    public function index(Request $req)
    {
        $komoditas = Komoditas::all();
        $kecamatans = Kecamatan::all();

        $query = HargaKomoditas::with(['komoditas','kecamatan','user'])->orderBy('tanggal','desc');
        

        if ($req->filled('komoditas_id')) $query->where('komoditas_id', $req->komoditas_id);
        if ($req->filled('kecamatan_id')) $query->where('kecamatan_id', $req->kecamatan_id);
        if ($req->filled('tanggal')) $query->whereDate('tanggal', $req->tanggal);


        
        $harga = $query->paginate(20)->withQueryString();

        return view('harga.index', compact('harga','komoditas','kecamatans'));
    }

    public function create()
    {
        $komoditas = Komoditas::all();
        return view('harga.create', compact('komoditas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required|exists:komoditas,id',
            'harga'        => 'required|numeric|min:0',
            'tanggal'      => 'required|date'
        ]);

        $user = auth()->user();

        HargaKomoditas::updateOrCreate(
            [
              'kecamatan_id' => $user->kecamatan_id,
              'komoditas_id' => $request->komoditas_id,
              'tanggal' => $request->tanggal
            ],
            [
              'user_id' => $user->id,
              'harga' => $request->harga,
              'keterangan' => $request->keterangan
            ]
        );

        return redirect()->route('harga.index')->with('success','Data harga tersimpan.');
    }

    public function chartData(Request $req)
    {
        $komoditas_id = $req->komoditas_id ?? Komoditas::first()->id;
        $kecamatan_id = $req->kecamatan_id ?? null;

        $q = HargaKomoditas::where('komoditas_id',$komoditas_id)
            ->orderBy('tanggal','asc')->limit(90);

        if ($kecamatan_id) $q->where('kecamatan_id',$kecamatan_id);

        $rows = $q->get(['tanggal','harga']);
        $labels = $rows->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->format('Y-m-d'));
        $data = $rows->pluck('harga');

        return response()->json(['labels'=>$labels,'data'=>$data]);
    }

    public function exportPdf(Request $req)
    {
        $query = HargaKomoditas::with(['komoditas','kecamatan','user'])->orderBy('tanggal','desc');

        if ($req->filled('komoditas_id')) $query->where('komoditas_id',$req->komoditas_id);
        if ($req->filled('kecamatan_id')) $query->where('kecamatan_id',$req->kecamatan_id);
        if ($req->filled('from')) $query->whereDate('tanggal','>=',$req->from);
        if ($req->filled('to')) $query->whereDate('tanggal','<=',$req->to);

        $rows = $query->get();

        $pdf = PDF::loadView('harga.report_pdf', compact('rows'));
        return $pdf->download('laporan_harga_'.now()->format('Ymd_His').'.pdf');
    }
}
