<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tentang TPID Kabupaten Kerinci</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
    color:#1e293b;
}

/* ================= NAVBAR (SAMA PERSIS) ================= */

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
}

.navbar h3{
    margin:0;
    font-weight:600;
    font-size:18px;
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

.login-btn{
    background:linear-gradient(135deg,#16a34a,#15803d);
    padding:8px 18px;
    border-radius:999px;
    color:#fff !important;
    font-weight:600;
}

/* ================= HERO ================= */

.hero{
    background:linear-gradient(135deg,#0a2d5a,#1e40af);
    color:#fff;
    padding:80px 70px;
}

.hero h1{
    font-size:34px;
    margin-bottom:20px;
}

.hero p{
    max-width:800px;
    line-height:1.7;
    opacity:.95;
}

/* ================= ORGANISASI PREMIUM ================= */

.org-wrapper{
    margin-top:60px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

.org-row{
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}

.connector{
    width:3px;
    height:40px;
    background:linear-gradient(to bottom,#2563eb,#1e40af);
    margin:5px 0;
    border-radius:2px;
    opacity:.6;
}

.org-card{
    padding:25px 30px;
    border-radius:18px;
    text-align:center;
    min-width:280px;
    transition:.4s ease;
    backdrop-filter:blur(15px);
}

.org-card.small{
    padding:15px 20px;
    font-size:14px;
}

/* Glassmorphism Effect */
.glass{
    background:rgba(255,255,255,0.15);
    border:1px solid rgba(255,255,255,0.25);
    box-shadow:0 10px 30px rgba(0,0,0,.1);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
}

.highlight{
    background:linear-gradient(135deg,#1e40af,#2563eb);
    color:white;
}

.org-card:hover{
    transform:translateY(-8px) scale(1.03);
    box-shadow:0 20px 50px rgba(0,0,0,.2);
}

/* GRID */
.org-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    width:100%;
    margin-top:20px;
}

/* ANIMASI SCROLL */
.fade-in{
    opacity:0;
    transform:translateY(40px);
    transition:all 0.8s ease;
}

.fade-in.show{
    opacity:1;
    transform:translateY(0);
}

/* ================= SECTION ================= */

.section{
    padding:70px;
    max-width:1200px;
    margin:auto;
}

.section h2{
    font-size:24px;
    margin-bottom:30px;
    color:#0a2d5a;
}

/* ================= CARD GRID ================= */

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    border:1px solid #e2e8f0;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    margin-top:0;
    color:#0a2d5a;
}

/* ================= LIST ================= */

ul{
    padding-left:18px;
    line-height:1.7;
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
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('tentang') }}">Tentang</a>
        <a href="{{ route('login') }}" class="login-btn">Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Tentang Tim Pengendali Inflasi Daerah (TPID)</h1>
    <p>
        Tim Pengendali Inflasi Daerah (TPID) Kabupaten Kerinci merupakan tim koordinasi lintas sektor 
        yang bertugas menjaga stabilitas harga dan mengendalikan inflasi daerah melalui pemantauan harga,
        pengendalian distribusi, serta koordinasi kebijakan dengan berbagai instansi terkait.
    </p>
</div>

<!-- GAMBARAN UMUM -->
<div class="section">
    <h2>Gambaran Umum TPID Kabupaten Kerinci</h2>
    <div class="card">
        TPID Kabupaten Kerinci berada di bawah koordinasi Sekretariat Daerah pada Bagian 
        Perekonomian dan Sumber Daya Alam (SDA). Dalam pelaksanaannya, TPID bekerja sama 
        dengan Dinas Perindustrian dan Perdagangan dalam melakukan survei harga komoditas 
        pangan secara rutin di pasar-pasar tradisional.
        <br><br>
        Berdasarkan penelitian, sistem lama masih menggunakan pencatatan manual sehingga 
        memperlambat proses analisis dan pengambilan keputusan dalam pengendalian inflasi.
    </div>
</div>

<!-- VISI MISI -->
<div class="section">
    <h2>Visi & Misi</h2>
    <div class="grid">
        <div class="card">
            <h3>Visi</h3>
            Mendukung terciptanya stabilitas harga yang terkendali dan berkesinambungan guna menjaga 
            pertumbuhan ekonomi serta meningkatkan kesejahteraan masyarakat Kabupaten Kerinci.
        </div>
        <div class="card">
            <h3>Misi</h3>
            <ul>
                <li>Memperkuat koordinasi pengendalian inflasi daerah.</li>
                <li>Menjaga ketersediaan pasokan dan kelancaran distribusi.</li>
                <li>Meningkatkan efektivitas komunikasi kebijakan.</li>
                <li>Mengembangkan sistem pemantauan harga berbasis teknologi.</li>
            </ul>
        </div>
    </div>
</div>

<!-- ================= STRUKTUR ORGANISASI PREMIUM ================= -->
<div class="section">
    <h2 class="fade-in">Struktur Organisasi TPID Kabupaten Kerinci</h2>

    <div class="org-wrapper">

        <!-- LEVEL 1 -->
        <div class="org-row fade-in">
            <div class="org-card glass">
                <h3>Pengarah</h3>
                <p>Bupati Kerinci</p>
                <p>Wakil Bupati</p>
            </div>
        </div>

        <div class="connector"></div>

        <!-- LEVEL 2 -->
        <div class="org-row fade-in">
            <div class="org-card glass highlight">
                <h3>Ketua</h3>
                <p>Sekretaris Daerah</p>
            </div>
        </div>

        <div class="connector"></div>

        <!-- LEVEL 3 -->
        <div class="org-row fade-in">
            <div class="org-card glass">
                <h3>Wakil Ketua</h3>
                <p>Perwakilan Bank Indonesia</p>
            </div>
        </div>

        <div class="connector"></div>

        <!-- LEVEL 4 -->
        <div class="org-row fade-in">
            <div class="org-card glass">
                <h3>Sekretaris</h3>
                <p>Asisten Perekonomian & Pembangunan</p>
            </div>
        </div>

        <div class="connector"></div>

        <!-- ANGGOTA GRID -->
        <div class="org-grid fade-in">
            <div class="org-card glass small">Kapolres Kerinci</div>
            <div class="org-card glass small">Dandim 0417 Kerinci</div>
            <div class="org-card glass small">Kejaksaan Negeri</div>
            <div class="org-card glass small">Inspektorat</div>
            <div class="org-card glass small">Bappeda-Litbang</div>
            <div class="org-card glass small">Disperindag</div>
            <div class="org-card glass small">Dinas Perikanan</div>
            <div class="org-card glass small">Dinas Perkebunan</div>
            <div class="org-card glass small">Dinas Sosial</div>
            <div class="org-card glass small">BPS Kerinci</div>
            <div class="org-card glass small">Perum Bulog</div>
        </div>

    </div>
</div>

<!-- KOMODITAS -->
<div class="section">
    <h2>Komoditas Pangan yang Dipantau</h2>
    <div class="card">
        TPID Kabupaten Kerinci memantau 48 jenis komoditas pangan strategis 
        seperti beras, cabai, bawang, minyak goreng, gula pasir, daging ayam, 
        daging sapi, telur, ikan, serta berbagai komoditas hortikultura lainnya.
    </div>
</div>

<footer>
© {{ date('Y') }} TPID Kabupaten Kerinci  
Sistem Informasi Monitoring Harga Pangan
</footer>

<script>
const faders = document.querySelectorAll('.fade-in');

const appearOptions = {
    threshold: 0.2
};

const appearOnScroll = new IntersectionObserver(function(entries,observer){
    entries.forEach(entry=>{
        if(!entry.isIntersecting) return;
        entry.target.classList.add('show');
        observer.unobserve(entry.target);
    });
},appearOptions);

faders.forEach(fader=>{
    appearOnScroll.observe(fader);
});
</script>

</body>
</html>