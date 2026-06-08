@extends('layouts.app')

@section('title','Transaksi Harga Harian')

@section('content')
<div class="p-8">

{{-- ============================= --}}
{{-- FORM FILTER (GET) --}}
{{-- ============================= --}}
<form method="GET" action="{{ route('user.harga.create') }}" class="mb-6">

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">

    <div class="flex flex-wrap items-end gap-6 justify-between">

        <div>
            <h2 class="text-base font-semibold text-slate-800">
                Transaksi Harga Harian
            </h2>
            <p class="text-xs text-slate-500">
                Input harga berdasarkan pasar dan tanggal
            </p>
        </div>

        <div class="flex flex-wrap items-end gap-4">

            <div class="w-56">
                <label class="block text-xs text-slate-500 mb-1">Pasar</label>
                <select name="pasar_id"
                    class="w-full h-9 px-3 text-sm border border-slate-300 rounded-lg">

                    <option value="">-- Pilih Pasar --</option>

                    @foreach($pasar as $p)
                        <option value="{{ $p->id }}"
                            {{ request('pasar_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="w-44">
                <label class="block text-xs text-slate-500 mb-1">Tanggal</label>
                <input type="date"
                    name="tanggal"
                    value="{{ request('tanggal', now()->toDateString()) }}"
                    class="w-full h-9 px-3 text-sm border border-slate-300 rounded-lg">
            </div>

            <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">
                Tampilkan
            </button>

            @if(request('pasar_id'))
<a href="{{ route('user.harga.download', [
    'pasar_id' => request('pasar_id'),
    'tanggal' => request('tanggal')
]) }}"
class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
    Download PDF
</a>
@endif

        </div>

    </div>

</div>
</form>

{{-- ============================= --}}
{{-- FORM SIMPAN (POST) --}}
{{-- ============================= --}}
<form action="{{ route('user.harga.store') }}" method="POST">
@csrf

<input type="hidden" name="pasar_id" value="{{ request('pasar_id') }}">
<input type="hidden" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}">

<div class="bg-white rounded-xl shadow-sm border border-slate-200">

<div class="overflow-x-auto">
<table class="w-full text-sm">

<thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wide">
<tr>
    <th class="px-6 py-4 text-left">Produk</th>
    <th class="px-6 py-4 text-center">Satuan</th>
    <th class="px-6 py-4 text-center">Harga Sebelumnya</th>
    <th class="px-6 py-4 text-center">Harga Hari Ini</th>
    <th class="px-6 py-4 text-center">Perubahan (%)</th>
    <th class="px-6 py-4 text-center">Aksi</th>
</tr>
</thead>

<tbody class="divide-y divide-slate-100">

@foreach($komoditas as $k)

@php
    $hargaSudahAda = $hargaHariIni[$k->id] ?? null;
    $kemarin = $hargaKemarin[$k->id] ?? 0;
@endphp

<tr class="hover:bg-slate-50 transition">

<td class="px-6 py-4 font-medium text-indigo-600">
    {{ $k->nama }}
</td>

<td class="px-6 py-4 text-center text-slate-600">
    {{ $k->satuan ?? 'kg' }}
</td>

<td class="px-6 py-4 text-center text-slate-500">
    Rp {{ number_format($kemarin,0,',','.') }}
</td>

<td class="px-6 py-4 text-center">

@if($hargaSudahAda)

    <span class="text-slate-800 font-semibold">
        Rp {{ number_format($hargaSudahAda,0,',','.') }}
    </span>

@else

    <span id="text-{{ $k->id }}" class="text-slate-700 font-medium">
        Rp 0,00
    </span>

    <input type="number"
           name="harga[{{ $k->id }}]"
           id="input-{{ $k->id }}"
           data-kemarin="{{ $kemarin }}"
           oninput="hitungPerubahan({{ $k->id }})"
           class="hidden w-28 h-9 border border-slate-300 rounded-lg px-2 text-center"
           placeholder="0">

@endif

</td>

<td class="px-6 py-4 text-center">

@php
    $perubahan = 0;

    if($hargaSudahAda && $kemarin > 0){
        $perubahan = (($hargaSudahAda - $kemarin) / $kemarin) * 100;
    }
@endphp

@if($hargaSudahAda && $kemarin > 0)

    @if($perubahan > 0)
        <span class="text-red-600 font-medium">
            ↑ {{ number_format($perubahan,2) }} %
        </span>
    @elseif($perubahan < 0)
        <span class="text-green-600 font-medium">
            ↓ {{ number_format(abs($perubahan),2) }} %
        </span>
    @else
        <span class="text-gray-500">
            0.00 %
        </span>
    @endif

@else
    <span class="text-gray-400">
        0.00 %
    </span>
@endif

</td>

<td class="px-6 py-4 text-center">

@if(!$hargaSudahAda && request('pasar_id'))

<button type="button"
    onclick="toggleInput({{ $k->id }})"
    class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-indigo-600 text-indigo-600 hover:text-white transition shadow">
    ✎
</button>

@elseif($hargaSudahAda)

<span class="text-green-600 text-sm font-medium">
    ✔ Sudah Input
</span>

@endif

</td>

</tr>

@endforeach

</tbody>
</table>
</div>
</div>

@if(request('pasar_id') && !$semuaSudahInput)
<div class="mt-6 flex justify-end">
    <button type="submit"
        class="bg-indigo-600 hover:bg-indigo-700
               text-white px-6 py-3 rounded-xl shadow-sm font-medium transition">
        Simpan Semua
    </button>
</div>
@endif

@if($semuaSudahInput)
<div class="mt-6 text-right">
    <span class="text-green-600 font-semibold">
        ✔ Semua harga sudah diinput untuk tanggal ini
    </span>
</div>
@endif

</form>

{{-- ============================= --}}
{{-- SCRIPT --}}
{{-- ============================= --}}
<script>

function formatRupiah(angka){
    return "Rp " + Number(angka).toLocaleString('id-ID');
}

function toggleInput(id){

    let input = document.getElementById('input-'+id);
    let text  = document.getElementById('text-'+id);

    if(input.classList.contains('hidden')){
        input.classList.remove('hidden');
        text.classList.add('hidden');
        input.focus();
    } else {
        input.classList.add('hidden');
        text.classList.remove('hidden');
    }
}

function hitungPerubahan(id){

    let input   = document.getElementById('input-'+id);
    let text    = document.getElementById('text-'+id);
    let kemarin = parseFloat(input.dataset.kemarin);
    let hariIni = parseFloat(input.value);
    let span    = document.getElementById('perubahan-'+id);

    if(!hariIni){
        text.innerHTML = "Rp 0,00";
        span.innerHTML = "0.00 %";
        span.className = "text-gray-500";
        return;
    }

    text.innerHTML = formatRupiah(hariIni);

    if(!kemarin || kemarin == 0){
        span.innerHTML = "0.00 %";
        span.className = "text-gray-500";
        return;
    }

    let perubahan = ((hariIni - kemarin) / kemarin) * 100;

    if(perubahan > 0){
        span.innerHTML = "↑ " + perubahan.toFixed(2) + " %";
        span.className = "text-red-600 font-medium";
    } else if(perubahan < 0){
        span.innerHTML = "↓ " + Math.abs(perubahan).toFixed(2) + " %";
        span.className = "text-green-600 font-medium";
    } else {
        span.innerHTML = "0.00 %";
        span.className = "text-gray-500";
    }
}

</script>

</div>
@endsection