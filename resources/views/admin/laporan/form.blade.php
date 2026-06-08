@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Download Laporan Harga Pangan
    </h1>
    <p class="text-sm text-gray-500">
        Unduh laporan harga komoditas berdasarkan pasar dan tanggal
    </p>
</div>

<div class="max-w-xl bg-white rounded-xl shadow-sm border">

    <div class="px-6 py-4 border-b bg-gray-50 rounded-t-xl">
        <h2 class="text-base font-semibold text-gray-700">
            Parameter Laporan
        </h2>
    </div>

    <!-- GANTI METHOD JADI GET -->
    <form action="{{ route('harga.download') }}"
          method="GET"
          class="px-6 py-5 space-y-5">

        <!-- PASAR -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Pasar
            </label>
            <select name="pasar_id"
                    required
                    class="w-full h-10 px-3 text-sm
                           border border-gray-300 rounded-lg
                           focus:ring-2 focus:ring-green-500
                           focus:border-green-500">
                @foreach($pasars as $pasar)
                    <option value="{{ $pasar->id }}">
                        {{ $pasar->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TANGGAL -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal
            </label>
            <input type="date"
                   name="tanggal"
                   value="{{ date('Y-m-d') }}"
                   required
                   class="w-full h-10 px-3 text-sm
                          border border-gray-300 rounded-lg
                          focus:ring-2 focus:ring-green-500
                          focus:border-green-500">
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                Download PDF
            </button>
        </div>

    </form>
</div>

@endsection