<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use Illuminate\Http\Request;

class KomoditasController extends Controller
{
    public function index()
    {
        $komoditas = Komoditas::paginate(10);
        return view('admin.komoditas.index', compact('komoditas'));
    }

    public function create()
    {
        return view('admin.komoditas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:komoditas,nama',
            'satuan' => 'nullable'
        ]);

        Komoditas::create($request->all());

        return redirect()->route('admin.komoditas.index')
            ->with('success', 'Komoditas berhasil ditambahkan');
    }

    public function edit(Komoditas $komoditas)
    {
        return view('admin.komoditas.edit', compact('komoditas'));
    }

    public function update(Request $request, Komoditas $komoditas)
    {
        $request->validate([
            'nama' => 'required|unique:komoditas,nama,' . $komoditas->id,
            'satuan' => 'nullable'
        ]);

        $komoditas->update($request->all());

        return redirect()->route('admin.komoditas.index')
            ->with('success', 'Komoditas berhasil diperbarui');
    }

    public function destroy(Komoditas $komoditas)
    {
        $komoditas->delete();

        return back()->with('success', 'Komoditas berhasil dihapus');
    }
}
