<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Models\Pasar;

class PasarController extends Controller
{
    public function index()
    {
        $pasar = Pasar::paginate(10);
        return view('admin.pasar.index', compact('pasar'));
    }

    public function create()
    {
        return view('admin.pasar.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|unique:pasar']);

        Pasar::create([
    'nama' => $request->nama
]);

        return redirect()->route('admin.pasar.index')->with('success', 'Pasar ditambahkan.');
    }

    public function edit(Pasar $pasar)
    {
        return view('admin.pasar.edit', compact('pasar'));
    }

    public function update(Request $request, Pasar $pasar)
    {
        $request->validate([
            'nama' => 'required|unique:pasar,nama,' . $pasar->id
        ]);

        $pasar->update(['nama' => $request->nama]);

        return redirect()->route('admin.pasar.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(Pasar $pasar)
    {
        $pasar->delete();
        return back()->with('success', 'Data dihapus.');
    }
}
