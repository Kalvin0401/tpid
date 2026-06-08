<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>TPID Kabupaten Kerinci</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
    color:#1e293b;
}

/* ================= NAVBAR MODERN ================= */

.navbar{
    position:sticky;
    top:0;
    z-index:999;
    background:linear-gradient(90deg,#0f172a,#0a2d5a);
    backdrop-filter:blur(6px);
    padding:16px 70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,.15);
}

.navbar-left{
    display:flex;
    align-items:center;
    gap:14px;
}

.navbar img{
    height:42px;
    filter:drop-shadow(0 2px 4px rgba(0,0,0,.4));
}

.navbar h3{
    margin:0;
    font-weight:600;
    font-size:18px;
    letter-spacing:.5px;
    color:#fff;
}

.navbar-menu{
    display:flex;
    align-items:center;
    gap:28px;
}

.navbar-menu a{
    position:relative;
    color:#e2e8f0;
    text-decoration:none;
    font-weight:500;
    font-size:14px;
    transition:.3s;
}

.navbar-menu a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-6px;
    width:0%;
    height:2px;
    background:#60a5fa;
    transition:.3s;
}

.navbar-menu a:hover{
    color:#fff;
}

.navbar-menu a:hover::after{
    width:100%;
}

/* LOGIN BUTTON PREMIUM */

.login-btn{
    background:linear-gradient(135deg,#16a34a,#15803d);
    padding:8px 18px;
    border-radius:999px;
    color:#fff !important;
    font-weight:600;
    box-shadow:0 4px 12px rgba(22,163,74,.4);
    transition:.3s;
}

.login-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(22,163,74,.6);
}

/* ================= MAIN ================= */
.main-section{
    display:grid;
    grid-template-columns: 1.6fr 1fr;
    gap:60px;
    padding:50px 70px;
    max-width:1500px;
    margin:auto;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    border-radius:18px;
    padding:28px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
    border:1px solid #e2e8f0;
}

.card h2{
    margin-top:0;
    font-size:20px;
    font-weight:600;
    color:#0a2d5a;
}

/* ================= CHART ================= */
.chart-wrapper{
    height:340px;
    margin-top:20px;
}

/* ================= SELECT ================= */
select{
    padding:9px 12px;
    border-radius:8px;
    border:1px solid #cbd5e1;
    font-size:14px;
    background:#f8fafc;
    transition:.2s;
}

select:focus{
    outline:none;
    border-color:#0a2d5a;
}

/* ================= SP2KP ================= */
.sp2kp-container{
    background:#ffffff;
    padding:28px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
    border:1px solid #e2e8f0;
}

.badge{
    background:#dbeafe;
    color:#1e3a8a;
    padding:6px 16px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.title-row{
    margin:18px 0 22px;
    font-size:14px;
    font-weight:600;
    color:#334155;
}

/* ================= FILTER ================= */
.filter-row{
    display:flex;
    gap:12px;
    margin-bottom:20px;
}

.filter-row input{
    flex:1;
    padding:9px 12px;
    border-radius:8px;
    border:1px solid #cbd5e1;
    background:#f8fafc;
}

.filter-row input:focus{
    outline:none;
    border-color:#0a2d5a;
}

/* ================= TABLE ================= */
.sp2kp-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

.sp2kp-table th{
    background:#0f172a;
    color:#fff;
    padding:12px;
    font-weight:600;
    font-size:13px;
}

.sp2kp-table td{
    padding:12px;
    border-bottom:1px solid #f1f5f9;
}

.sp2kp-table tbody tr:hover{
    background:#f8fafc;
    transition:0.2s;
}

.sp2kp-table thead th{
    position:sticky;
    top:0;
    z-index:2;
}

.text-right{ text-align:right; }

.up{
    color:#dc2626;
    font-weight:600;
}

.down{
    color:#16a34a;
    font-weight:600;
}

select, input[type="date"]{
    padding:8px 12px;
    border-radius:8px;
    border:1px solid #cbd5e1;
    font-size:14px;
    background:#f8fafc;
    transition:.2s;
}

select:focus,
input[type="date"]:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 2px rgba(37,99,235,0.15);
}

/* ================= FOOTER ================= */
footer{
    background:#0a2d5a;
    color:#fff;
    text-align:center;
    padding:20px;
    margin-top:70px;
    font-size:14px;
}

/* ================= RESPONSIVE ================= */
@media(max-width:1000px){
    .main-section{
        grid-template-columns:1fr;
        padding:30px 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="navbar-left">
        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiAVAA6CUfvzqFzxTEFlotKvg_Tcv1_9oqFoipK9WmzsVQ4DiqasXTAlSa1B-Rn79jL96OgUYZm2PXs22B3s6iW-BmL-8OLVAjHH0MGswOYwSBUHgJ90qfMWZ2iDBSqdO1Zs3XFv-CkGproFAGH5J-gAOzQkSwQM46QXJ8npW6u6MSj_EY3jyzuCA/w247-h320/Kabupaten%20Kerinci%20[KoleksiLogo.com].png">
        <h3>TPID Kabupaten Kerinci</h3>
    </div>
    <div class="navbar-menu">
        <a href="#">Beranda</a>
        <a href="{{ route('tentang') }}">Tentang</a>
        <a href="{{ route('login') }}" class="login-btn">Login</a>
    </div>
</div>

<div class="main-section">

    <!-- GRAFIK -->
    <div class="card">
    <h2>Perkembangan Harga Komoditas</h2>

    <!-- Dropdown -->
    <select id="komoditasSelect" onchange="updateChart()" style="margin-top:10px;">
        @foreach($komoditasList as $item)
            <option value="{{ $item->id }}">{{ $item->nama }}</option>
        @endforeach
    </select>

    <!-- Filter Tanggal Grafik (DIPISAH) -->
    <div class="chart-wrapper">
        <canvas id="chartHarga"></canvas>
    </div>
</div>

    <!-- TABEL -->
    <div class="sp2kp-container">
    <span class="badge">BAHAN POKOK</span>
    <div class="title-row">
        Perbandingan Harga Berdasarkan Filter Tanggal
    </div>

    <div class="filter-row">
        <input type="date" id="date1" onchange="updateTable()">
        <input type="date" id="date2" onchange="updateTable()">
    </div>

    <!-- WRAPPER SCROLL -->
    <div style="max-height:400px; overflow-y:auto; border-radius:12px;">
        <table class="sp2kp-table">
            <thead>
                <tr id="tableHeader">
                    <th>Komoditas</th>
                    <th>Unit</th>
                    <th class="text-right">-</th>
                    <th class="text-right">-</th>
                    <th class="text-right">Perubahan</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
    </div>
</div>

</div>

<footer>
© {{ date('Y') }} TPID Kabupaten Kerinci  
Sistem Informasi Monitoring Harga Pangan
</footer>

<script>

const chartData = @json($chartData);

/* ================== FORMAT TANGGAL ================== */
function formatDate(dateString){
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2,'0');
    const month = date.toLocaleString('id-ID',{month:'short'});
    return day+' '+month;
}

/* ================== GRAFIK ================== */

let ctx = document.getElementById('chartHarga').getContext('2d');

let hargaChart = new Chart(ctx,{
    type:'line',
    data:{
        labels:[],
        datasets:[{
            label:'',
            data:[],
            borderColor:'#2563eb',
            backgroundColor:'rgba(37,99,235,0.15)',
            borderWidth:3,
            pointRadius:4,
            pointBackgroundColor:'#2563eb',
            fill:true,
            tension:.4
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{ display:true }
        }
    }
});

/* ================== AUTO 30 DATA TERAKHIR ================== */

function updateChart(){

    const selected = document.getElementById('komoditasSelect').value;
    const item = chartData[selected];
    if(!item) return;

    let labels = [];
    let values = [];

    const total = item.tanggal.length;
    const startIndex = total > 30 ? total - 30 : 0;

    for(let i = startIndex; i < total; i++){
        labels.push(formatDate(item.tanggal[i]));
        values.push(item.data[i]);
    }

    hargaChart.data.labels = labels;
    hargaChart.data.datasets[0].data = values;
    hargaChart.data.datasets[0].label = item.nama;

    hargaChart.update();
}

/* ================== TABEL KANAN ================== */

function updateTable(){

    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';

    let semuaTanggal = [];

    // Kumpulkan semua tanggal unik dari semua komoditas
    Object.keys(chartData).forEach(key => {
        chartData[key].tanggal.forEach(tgl => {
            if(!semuaTanggal.includes(tgl)){
                semuaTanggal.push(tgl);
            }
        });
    });

    // Urutkan tanggal
    semuaTanggal.sort();

    if(semuaTanggal.length === 0){
        tbody.innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:15px">Belum ada data</td></tr>';
        return;
    }

    let d1, d2;

    // Jika user pilih filter manual
    const input1 = document.getElementById('date1').value;
    const input2 = document.getElementById('date2').value;

    if(input1 && input2){
        d1 = input1;
        d2 = input2;
    } else {
        // Default → 2 tanggal terakhir yang ada
        if(semuaTanggal.length >= 2){
            d1 = semuaTanggal[semuaTanggal.length - 2];
            d2 = semuaTanggal[semuaTanggal.length - 1];
        } else {
            d1 = semuaTanggal[0];
            d2 = semuaTanggal[0];
        }
    }

    // Update header
    document.getElementById('tableHeader').innerHTML = `
        <th>Komoditas</th>
        <th>Unit</th>
        <th class="text-right">${formatDate(d1)}</th>
        <th class="text-right">${formatDate(d2)}</th>
        <th class="text-right">Perubahan</th>
    `;

    let adaData = false;

    Object.keys(chartData).forEach(key => {

        const item = chartData[key];

        let price1 = null;
        let price2 = null;

        item.tanggal.forEach((tgl,index)=>{
            if(tgl === d1) price1 = item.data[index];
            if(tgl === d2) price2 = item.data[index];
        });

        if(price1 !== null && price2 !== null){

            adaData = true;

            let change = 0;

            if(price1 > 0){
                change = ((price2 - price1) / price1) * 100;
            }

            let changeHtml = '0%';

            if(change > 0){
                changeHtml = `<span class="up">↑ ${change.toFixed(2)}%</span>`;
            } else if(change < 0){
                changeHtml = `<span class="down">↓ ${Math.abs(change).toFixed(2)}%</span>`;
            }

            tbody.innerHTML += `
            <tr>
                <td>${item.nama ?? ''}</td>
                <td>${item.satuan ?? 'kg'}</td>
                <td class="text-right">Rp ${Number(price1).toLocaleString('id-ID')}</td>
                <td class="text-right">Rp ${Number(price2).toLocaleString('id-ID')}</td>
                <td class="text-right">${changeHtml}</td>
            </tr>`;
        }

    });

    if(!adaData){
        tbody.innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:15px">Data tidak tersedia</td></tr>';
    }

}



/* ================== LOAD AWAL ================== */
updateChart();
updateTable();

</script>

</body>
</html>