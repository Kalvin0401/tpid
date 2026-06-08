<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Models\Pasar;

class KecamatanController extends Controller
{
    public function index()
    {
        $pasar = Pasar::paginate(10);
        return view('admin.kecamatan.index', compact('pasar'));
    }

    public function create()
    {
        return view('admin.kecamatan.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|unique:pasar']);

        Pasar::create([
    'nama' => $request->nama
]);

        return redirect()->route('admin.kecamatan.index')->with('success', 'Pasar ditambahkan.');
    }

    public function edit(Pasar $pasar)
    {
        return view('admin.kecamatan.edit', compact('pasar'));
    }

    public function update(Request $request, Pasar $pasar)
    {
        $request->validate([
            'nama' => 'required|unique:pasar,nama,' . $pasar->id
        ]);

        $pasar->update(['nama' => $request->nama]);

        return redirect()->route('admin.kecamatan.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(Pasar $pasar)
    {
        $pasar->delete();
        return back()->with('success', 'Data dihapus.');
    }
}
