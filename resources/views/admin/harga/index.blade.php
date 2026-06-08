@extends('layouts.admin')

@section('content')

<!-- ================= HEADER ================= -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Data Harga Komoditas
        </h1>
        <p class="text-sm text-gray-500">
            Rekapan seluruh data yang diinput oleh petugas lapangan
        </p>
    </div>

    <div class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg text-sm font-semibold">
        Total Data : {{ $data->total() }}
    </div>
</div>


<!-- ================= FILTER CARD ================= -->
<div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 mb-6">

<form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">

    <!-- Tanggal -->
    <div>
        <label class="text-xs text-gray-500 uppercase">Filter Tanggal</label>
        <input type="date" name="tanggal"
            value="{{ request('tanggal') }}"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-600">
    </div>

    <!-- Bulan -->
    <div>
        <label class="text-xs text-gray-500 uppercase">Filter Bulan</label>
        <input type="month" name="bulan"
            value="{{ request('bulan') }}"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-600">
    </div>

    <!-- Pasar -->
    <div>
        <label class="text-xs text-gray-500 uppercase">Filter Pasar</label>
        <select name="pasar_id"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-600">
            <option value="">Semua Pasar</option>
            @foreach($pasarList as $p)
                <option value="{{ $p->id }}"
                    {{ request('pasar_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Search -->
    <div>
        <label class="text-xs text-gray-500 uppercase">Cari Komoditas</label>
        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Contoh: Beras"
            class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-600">
    </div>

    <!-- Tombol -->
    <div class="flex items-end gap-2">
        <button type="submit"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm shadow">
            Filter
        </button>

        <a href="{{ route('admin.harga.index') }}"
            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm">
            Reset
        </a>
    </div>

</form>

<!-- ================= EXPORT SECTION ================= -->
<div class="mt-6 pt-4 border-t flex justify-between items-center">

    <p class="text-sm text-gray-500">
        Download Rekapan Harga Perbulan
    </p>

    <form action="{{ route('admin.harga.export.download') }}"
          method="POST"
          class="flex gap-2 items-center">
        @csrf

        <!-- PASAR -->
        <select name="pasar_id"
            required
            class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-600">
            <option value="">Pilih Pasar</option>
            @foreach($pasarList as $p)
                <option value="{{ $p->id }}">
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>

        <!-- BULAN -->
        <input type="month"
               name="bulan"
               required
               class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-600">

        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm shadow">
            Download Excel
        </button>
    </form>

</div>

</div>


<!-- ================= ALERT ================= -->
@if(session('success'))
<div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-4 text-sm">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm">
    {{ session('error') }}
</div>
@endif


<!-- ================= TABLE ================= -->
<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">No</th>
                    <th class="px-5 py-3 text-left">Tanggal</th>
                    <th class="px-5 py-3 text-left">Pasar</th>
                    <th class="px-5 py-3 text-left">Komoditas</th>
                    <th class="px-5 py-3 text-left">Harga</th>
                    <th class="px-5 py-3 text-left">Petugas</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

            @forelse($data as $index => $item)
            <tr class="hover:bg-gray-50 transition duration-200">

                <td class="px-5 py-3 text-gray-500">
                    {{ $data->firstItem() + $index }}
                </td>

                <td class="px-5 py-3">
                    <span class="bg-gray-100 px-3 py-1 rounded-md text-xs">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                    </span>
                </td>

                <td class="px-5 py-3">
                    {{ $item->pasar->nama ?? '-' }}
                </td>

                <td class="px-5 py-3 font-medium text-gray-800">
                    {{ $item->komoditas->nama ?? '-' }}
                </td>

                <td class="px-5 py-3">
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-md font-semibold">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </span>
                </td>

                <td class="px-5 py-3">
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-md text-xs font-semibold">
                        {{ $item->user->name ?? '-' }}
                    </span>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-10 text-gray-400">
                    Data belum tersedia
                </td>
            </tr>
            @endforelse

            </tbody>

        </table>
    </div>

    <!-- PAGINATION -->
    <div class="p-5 border-t bg-gray-50">
        {{ $data->withQueryString()->links() }}
    </div>

</div>

@endsection