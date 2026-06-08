<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-size: 11px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:4px; text-align:center; }
        th { background:#eee; }

        .naik { color: green; font-weight: bold; }
        .turun { color: red; font-weight: bold; }
        .tetap { color: #000; }
    </style>
</head>
<body>

<h3 align="center">PERKEMBANGAN HARGA BAHAN PANGAN</h3>
<p align="center">
    Kecamatan {{ $kecamatan->nama }} <br>
    Tanggal {{ $tanggal->translatedFormat('d F Y') }}
</p>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Bahan Pangan</th>
    <th>Satuan</th>
    <th>
        Hari Sebelumnya<br>
        ({{ $kemarin->format('d-m-Y') }})
    </th>
    <th>
        Hari Ini<br>
        ({{ $tanggal->format('d-m-Y') }})
    </th>
    <th>Perubahan (Rp)</th>
    <th>Perubahan (%)</th>
</tr>
</thead>
<tbody>

@php $no = 1; @endphp
@foreach($dataHariIni as $komoditasId => $hariIni)

@php
    $kemarinData = $dataKemarin[$komoditasId] ?? null;

    $hargaHariIni = $hariIni->harga ?? 0;
    $hargaKemarin = $kemarinData->harga ?? 0;

    $selisih = $hargaHariIni - $hargaKemarin;

    $persen = $hargaKemarin > 0
        ? ($selisih / $hargaKemarin) * 100
        : 0;

    if ($selisih > 0) $class = 'naik';
    elseif ($selisih < 0) $class = 'turun';
    else $class = 'tetap';
@endphp

<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $hariIni->komoditas->nama }}</td>
    <td>{{ $hariIni->komoditas->satuan }}</td>
    <td>{{ number_format($hargaKemarin, 0, ',', '.') }}</td>
    <td>{{ number_format($hargaHariIni, 0, ',', '.') }}</td>

    <td class="{{ $class }}">
        {{ $selisih > 0 ? '+' : '' }}
        {{ number_format($selisih, 0, ',', '.') }}
    </td>

    <td class="{{ $class }}">
        {{ $persen > 0 ? '+' : '' }}
        {{ number_format($persen, 2) }}%
    </td>
</tr>

@endforeach

</tbody>
</table>

</body>
</html>
