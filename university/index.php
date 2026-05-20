<?php include 'templates/header.php'; ?>
<?php include 'templates/navbar.php'; ?>

<style>

body{
    background:
    linear-gradient(
        135deg,
        #2e1065,
        #6d28d9
    );
    min-height:100vh;
    font-family:sans-serif;
    overflow-x:hidden;
}

/* HERO */

.hero-section{
    padding:120px 0;
    position:relative;
}

/* GLASS CARD */

.hero-card{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:35px;
    padding:70px 50px;
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.25);
}

/* TITLE */

.hero-title{
    font-size:60px;
    font-weight:800;
    line-height:1.2;
}

/* TEXT */

.hero-text{
    font-size:20px;
    color:#e9d5ff;
    margin-top:20px;
}

/* BUTTON */

.btn-register{
    background:white;
    color:#6d28d9;
    border:none;
    border-radius:50px;
    padding:14px 35px;
    font-size:18px;
    font-weight:700;
    transition:.3s;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
}

.btn-register:hover{
    transform:translateY(-5px);
    background:#ede9fe;
    color:#5b21b6;
}

/* IMAGE */

.hero-img{
    width:100%;
    animation:float 3s ease-in-out infinite;
}

/* ANIMATION */

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-12px);
    }

    100%{
        transform:translateY(0px);
    }

}

/* INFO BOX */

.info-box{
    background:rgba(255,255,255,0.1);
    border-radius:25px;
    padding:25px;
    text-align:center;
    color:white;
    height:100%;
    border:1px solid rgba(255,255,255,0.1);
    transition:.3s;
}

.info-box:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.15);
}

.info-icon{
    font-size:45px;
    margin-bottom:15px;
}

</style>

<!-- HERO -->

<div class="container hero-section">

<div class="hero-card">

<div class="row align-items-center">

<!-- TEXT -->

<div class="col-lg-6">

<h1 class="hero-title">

🎓 UNIVERSITY
<br>
ADMISSION SYSTEM

</h1>

<p class="hero-text">

Sistem Informasi Penerimaan Mahasiswa Baru
yang modern, cepat, dan mudah digunakan.

</p>

<a href="register.php"
class="btn btn-register mt-4">

Daftar Sekarang →

</a>

</div>

<!-- IMAGE -->

<div class="col-lg-6 text-center">

<img
src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
class="hero-img">

</div>

</div>

<!-- INFO -->

<div class="row mt-5 g-4">

<div class="col-md-4">

<div class="info-box">

<div class="info-icon">
📋
</div>

<h4>
Pendaftaran Online
</h4>

<p>
Daftar mahasiswa baru dengan mudah secara online.
</p>

</div>

</div>

<div class="col-md-4">

<div class="info-box">

<div class="info-icon">
📅
</div>

<h4>
Jadwal Ujian
</h4>

<p>
Informasi jadwal ujian dan seleksi tersedia realtime.
</p>

</div>

</div>

<div class="col-md-4">

<div class="info-box">

<div class="info-icon">
🏆
</div>

<h4>
Hasil Seleksi
</h4>

<p>
Cek hasil seleksi dan pengumuman kelulusan secara cepat.
</p>

</div>

</div>

</div>

</div>

</div>

<?php include 'templates/footer.php'; ?>