@extends('layouts.app')

@section('content')
<div class="p-8 bg-gradient-to-br from-slate-50 to-indigo-50 min-h-screen">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Dashboard Petugas
        </h1>
        <p class="text-sm text-gray-500">
            Monitoring inflasi dan aktivitas input harga
        </p>
    </div>

    <!-- STAT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <!-- INPUT HARI INI -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-indigo-600">
            <p class="text-sm text-gray-500">Input Hari Ini</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">
                {{ $inputHariIni }}
            </p>
        </div>

        <!-- INFLASI BULAN INI -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 
            {{ $inflasiBulanIni >= 0 ? 'border-red-600' : 'border-green-600' }}">
            <p class="text-sm text-gray-500">Inflasi Bulan Ini</p>
            <p class="text-3xl font-bold mt-2
                {{ $inflasiBulanIni >= 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ number_format($inflasiBulanIni,2) }}%
            </p>
        </div>

        <!-- STATUS -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-600">
            <p class="text-sm text-gray-500">Status Akun</p>
            <p class="text-xl font-semibold text-green-600 mt-2">
                Aktif
            </p>
        </div>

    </div>

    <!-- GRAFIK -->
   <!-- GRAFIK -->
<div class="bg-white rounded-2xl shadow-xl p-8 mt-6">

    <!-- HEADER GRAFIK -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-gray-800">
            Grafik Inflasi 30 Hari Terakhir
        </h2>
        <span class="text-sm text-gray-400">
            Perubahan Harian (%)
        </span>
    </div>

    <!-- WRAPPER GRAFIK -->
    <div class="pt-4 border-t border-gray-100">
        <div class="h-[400px] px-4">
            <canvas id="inflasiChart"></canvas>
        </div>
    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

const ctx = document.getElementById('inflasiChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Inflasi Harian (%)',
            data: @json($inflasiHarian),
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239,68,68,0.15)',
            fill: true,
            tension: 0.4,
            borderWidth: 2,
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#374151'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

</script>

@endsection