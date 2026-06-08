@extends('layouts.admin')

@section('content')

<div class="h-[calc(100vh-80px)] flex flex-col overflow-y-auto pb-8 pr-2">

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg mb-4 relative">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 relative">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gradient-to-r from-emerald-800 to-green-700 text-white p-5 rounded-xl shadow-lg mb-4 relative overflow-hidden shrink-0">

        <div class="absolute right-6 -top-4 opacity-10 text-[80px] font-bold pointer-events-none">
            TPID
        </div>

        <div class="flex justify-between items-center relative z-10">
            <div>
                <h1 class="text-2xl font-bold tracking-wide">
                    Dashboard Admin TPID Kabupaten Kerinci
                </h1>
                <p class="text-green-100 text-sm">
                    Monitoring dan Analisis Inflasi Daerah
                </p>
            </div>

            <div>
                <button type="button" onclick="toggleModal('modalTambahUser')" 
                   class="bg-white text-emerald-700 hover:bg-emerald-50 font-semibold py-2 px-4 rounded-lg shadow-md transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Tambah User
                </button>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-3 gap-4 mb-4 shrink-0">
        <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-emerald-600">
            <p class="text-xs text-gray-500 uppercase">Total Pasar</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">
                {{ $totalKecamatan }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-blue-600">
            <p class="text-xs text-gray-500 uppercase">Total Komoditas</p>
            <p class="text-3xl font-bold text-blue-700 mt-1">
                {{ $totalKomoditas }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-indigo-600">
            <p class="text-xs text-gray-500 uppercase">Total Data Harga</p>
            <p class="text-3xl font-bold text-indigo-700 mt-1">
                {{ $totalHarga }}
            </p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-gray-100 flex flex-col mb-4 min-h-[400px] shrink-0">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700">
                Grafik Inflasi Kabupaten Kerinci
            </h3>

            <select id="filterJenis"
                class="border rounded px-3 py-1 text-sm focus:ring-2 focus:ring-emerald-600">
                <option value="mom">MoM</option>
                <option value="yoy">YoY</option>
                <option value="ytd">YtD</option>
            </select>
        </div>

        <div class="flex-1 relative">
            <canvas id="inflasiChart"></canvas>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-gray-100 shrink-0">
        <h3 class="font-semibold text-gray-700 mb-4">Daftar Pengguna Sistem</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm border-b">
                        <th class="p-3 font-medium">Nama</th>
                        <th class="p-3 font-medium">Email</th>
                        <th class="p-3 font-medium">Role</th>
                        <th class="p-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="border-b text-gray-700 text-sm hover:bg-gray-50">
                        <td class="p-3">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs rounded uppercase font-semibold">
                                {{ $user->role ?? 'User' }}
                            </span>
                        </td>
                        <td class="p-3 flex justify-center gap-3">
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada data user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="modalTambahUser" class="fixed inset-0 z-[99] hidden bg-black bg-opacity-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-800">Tambah User Baru</h3>
            <button type="button" onclick="toggleModal('modalTambahUser')" class="text-gray-400 hover:text-red-500 transition-colors">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Nama Pengguna</label>
                <input type="text" name="name" required 
                       class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Email</label>
                <input type="email" name="email" required 
                       class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Password</label>
                <input type="password" name="password" required 
                       class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Role</label>
                <select name="role" required 
                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    <option value="user">User Biasa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100 mt-6">
                <button type="button" onclick="toggleModal('modalTambahUser')" 
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// =============== SCRIPT GRAFIK ===============
const labels = @json($labels);
const dataMoM = @json($inflasiMoM);
const dataYoY = @json($inflasiYoY);
const dataYtD = @json($inflasiYtD);

const ctx = document.getElementById('inflasiChart');

let chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'MoM (%)',
            data: dataMoM,
            borderColor: '#047857',
            backgroundColor: 'rgba(4,120,87,0.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 800
        },
        plugins: {
            legend: {
                labels: { font: { size: 12 } }
            }
        },
        scales: {
            y: {
                title: { display: true, text: 'Persentase (%)' },
                ticks: { callback: value => value + '%' },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                title: { display: true, text: 'Periode' },
                grid: { display: false }
            }
        }
    }
});

document.getElementById('filterJenis').addEventListener('change', function() {
    let selected = this.value;

    if (selected === 'mom') {
        chart.data.datasets[0].data = dataMoM;
        chart.data.datasets[0].label = 'MoM (%)';
        chart.data.datasets[0].borderColor = '#047857';
        chart.data.datasets[0].backgroundColor = 'rgba(4,120,87,0.1)';
    }

    if (selected === 'yoy') {
        chart.data.datasets[0].data = dataYoY;
        chart.data.datasets[0].label = 'YoY (%)';
        chart.data.datasets[0].borderColor = '#b91c1c';
        chart.data.datasets[0].backgroundColor = 'rgba(185,28,28,0.1)';
    }

    if (selected === 'ytd') {
        chart.data.datasets[0].data = dataYtD;
        chart.data.datasets[0].label = 'YtD (%)';
        chart.data.datasets[0].borderColor = '#1d4ed8';
        chart.data.datasets[0].backgroundColor = 'rgba(29,78,216,0.1)';
    }

    chart.update();
});

// =============== SCRIPT MODAL ===============
function toggleModal(modalID) {
    const modal = document.getElementById(modalID);
    modal.classList.toggle("hidden");
}
</script>

@endsection