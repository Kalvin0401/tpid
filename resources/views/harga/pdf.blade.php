<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Harga Harian</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        @font-face {
    font-family: 'Calibri';
    src: url("{{ public_path('fonts/calibri.ttf') }}") format("truetype");
    font-weight: normal;
    font-style: normal;
}

@font-face {
    font-family: 'Calibri';
    src: url("{{ public_path('fonts/calibrib.ttf') }}") format("truetype");
    font-weight: bold;
}

@font-face {
    font-family: 'Calibri';
    src: url("{{ public_path('fonts/calibrii.ttf') }}") format("truetype");
    font-style: italic;
}

body {
    font-family: 'Calibri', sans-serif;
    font-size: 12px;
}

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2b6cb0;
            color: white;
            padding: 6px;
            border: 1px solid #ddd;
        }

        td {
            padding: 5px;
            border: 1px solid #ddd;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .header {
            margin-bottom: 20px;
        }

        .header h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .info {
            margin-bottom: 15px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN HARIAN</h2>
    <p style="text-align:center;">
        Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}
    </p>
</div>

<div class="info">
    <p>Provinsi : Jambi</p>
    <p>Kabupaten/Kota : Kab. Kerinci</p>
    <p>Pasar Pantauan : {{ $pasar->nama ?? '-' }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Sub-Variant</th>
            <th>Satuan</th>
            <th>Unit</th>
            <th>Harga Hari Ini</th>
            <th>Harga Sebelumnya</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $item)

        @php
            $kemarin = $dataKemarin[$item->komoditas_id]->harga ?? 0;
        @endphp

        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $item->komoditas->nama }}</td>
            <td class="text-center">{{ $item->komoditas->satuan ?? 'kg' }}</td>
            <td class="text-center">1</td>
            <td class="text-right">Rp {{ number_format($item->harga,0,',','.') }}</td>
            <td class="text-right">Rp {{ number_format($kemarin,0,',','.') }}</td>
        </tr>

        @endforeach
    </tbody>
</table>

</body>
</html>