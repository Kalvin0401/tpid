@extends('layouts.app')

@section('title','Data Harga Komoditas')

@section('content')
<div class="space-y-6">

    <!-- ================= HEADER ================= -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Data Harga Komoditas
            </h2>
            <p class="text-sm text-gray-500">
                Daftar harga komoditas yang telah diinput oleh petugas
            </p>
        </div>

        <a href="{{ route('user.harga.create') }}"
           class="inline-flex items-center gap-2
                  px-5 py-2.5
                  bg-indigo-600 hover:bg-indigo-700
                  text-white rounded-lg
                  shadow-md shadow-indigo-200
                  text-sm font-medium transition">
            ➕ Tambah Data
        </a>
    </div>

    <!-- ================= FILTER CARD ================= -->
    <!-- ================= FILTER CARD (COMPACT) ================= -->
<form method="GET"
      class="bg-white rounded-lg
             px-4 py-3
             shadow-sm ring-1 ring-gray-200
             space-y-3">

    <!-- ROW UTAMA -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-3 items-end">

        <!-- SEARCH -->
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-semibold text-gray-500 mb-0.5">
                Pencarian
            </label>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari komoditas / pasar"
                   class="w-full h-9 px-3 text-sm
                          border border-gray-300 rounded-md
                          focus:ring-1 focus:ring-indigo-500
                          focus:border-indigo-500">
        </div>

        <!-- FILTER TANGGAL -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-500 mb-0.5">
                Tanggal
            </label>
            <input type="date"
                   name="tanggal"
                   value="{{ request('tanggal') }}"
                   class="w-full h-9 px-3 text-sm
                          border border-gray-300 rounded-md
                          focus:ring-1 focus:ring-indigo-500
                          focus:border-indigo-500">
        </div>

        <!-- FILTER KOMODITAS -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-500 mb-0.5">
                Komoditas
            </label>
            <select name="komoditas"
                    class="w-full h-9 px-3 text-sm
                           border border-gray-300 rounded-md
                           focus:ring-1 focus:ring-indigo-500
                           focus:border-indigo-500">
                <option value="">Semua</option>
                @foreach($komoditas as $k)
                    <option value="{{ $k->id }}"
                        {{ request('komoditas') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <!-- BUTTON -->
    <div class="flex justify-end gap-2 pt-1">
        <button type="submit"
                class="px-4 py-1.5
                       bg-indigo-600 hover:bg-indigo-700
                       text-white text-xs
                       rounded-md transition">
            Cari
        </button>

        <a href="{{ route('user.harga.index') }}"
           class="px-4 py-1.5
                  bg-gray-200 hover:bg-gray-300
                  text-gray-700 text-xs
                  rounded-md transition">
            Reset
        </a>
    </div>

</form>


    <!-- ================= TABLE ================= -->
    <div class="bg-white rounded-xl
                shadow-sm ring-1 ring-gray-200
                overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-gray-700 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">Pasar</th>
                    <th class="px-4 py-3 text-left">Komoditas</th>
                    <th class="px-4 py-3 text-left">Harga (Rp)</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $row)
                <tr class="border-t hover:bg-indigo-50/40 transition">
                    <td class="px-4 py-3">
                        {{ $row->pasar->nama }}
                    </td>

                    <td class="px-4 py-3 font-medium">
                        {{ $row->komoditas->nama }}
                    </td>

                    <td class="px-4 py-3 font-semibold text-indigo-600">
                        Rp {{ number_format($row->harga,0,',','.') }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-10 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <span class="text-3xl">📭</span>
                            <p class="font-medium">Data tidak ditemukan</p>
                            <span class="text-sm text-gray-400">
                                Coba ubah filter atau kata kunci pencarian
                            </span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ================= PAGINATION ================= -->
    <div class="pt-4">
        {{ $data->links() }}
    </div>

</div>
@endsection
