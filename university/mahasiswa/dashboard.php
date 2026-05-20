<?php

session_start();

include '../config/database.php';
include '../templates/header.php';

$user_id = $_SESSION['id'];

$query = mysqli_query($conn,

"SELECT

pendaftaran.*,

dokumen.foto,
dokumen.ijazah,
dokumen.rapor,
dokumen.ktp,

jadwal_ujian.tanggal,
jadwal_ujian.jam,
jadwal_ujian.lokasi,
jadwal_ujian.keterangan,

ospek.tanggal as tanggal_ospek,
ospek.lokasi as lokasi_ospek,
ospek.perlengkapan,
ospek.judul

FROM pendaftaran

LEFT JOIN dokumen
ON dokumen.user_id = pendaftaran.user_id

LEFT JOIN jadwal_ujian
ON jadwal_ujian.id = pendaftaran.user_id

LEFT JOIN ospek
ON 1=1

WHERE pendaftaran.user_id='$user_id'

ORDER BY ospek.id DESC
LIMIT 1"

);

$data = mysqli_fetch_assoc($query);

?>

<style>

body{
    background:linear-gradient(
    135deg,
    #2e1065,
    #6d28d9
    );
    min-height:100vh;
    font-family:sans-serif;
}

.navbar{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
}

.card-welcome{
    background:rgba(255,255,255,0.12);
    border-radius:30px;
    padding:50px;
    color:white;
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.menu-card{
    border:none;
    border-radius:25px;
    padding:30px;
    text-align:center;
    transition:0.3s;
    height:100%;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.menu-card:hover{
    transform:translateY(-8px);
}

.menu-icon{
    font-size:45px;
    margin-bottom:15px;
}

a{
    text-decoration:none;
}

.schedule-card{
    max-width:750px;
    margin:auto;
}

</style>

<nav class="navbar navbar-expand-lg navbar-dark py-3">

<div class="container">

<a class="navbar-brand fw-bold fs-4"
href="dashboard.php">

🎓 University

</a>

<a href="../logout.php"
class="btn btn-light rounded-pill px-4">

🚪 Logout

</a>

</div>

</nav>

<div class="container py-5">

<div class="card-welcome text-center mb-5">

<h1 class="fw-bold display-5">

Selamat Datang,
<?php echo $_SESSION['nama']; ?> 👋

</h1>

<p class="fs-5 mt-3">
Dashboard Mahasiswa
</p>

</div>

<div class="row g-4">

<!-- PENDAFTARAN -->

<div class="col-md-4">

<?php if(empty($data['id'])){ ?>

<a href="daftar.php">

<div class="menu-card bg-white">

<div class="menu-icon">📋</div>

<h4>Isi Pendaftaran</h4>

<p class="text-muted">
Lengkapi biodata pendaftaran mahasiswa.
</p>

</div>

</a>

<?php } else { ?>

<div class="menu-card bg-light">

<div class="menu-icon">✅</div>

<h4>Pendaftaran Sudah Diisi</h4>

<p class="text-muted">
Data pendaftaran sudah tersimpan.
</p>

</div>

<?php } ?>

</div>

<!-- DOKUMEN -->

<div class="col-md-4">

<?php

if(
empty($data['foto']) &&
empty($data['ijazah']) &&
empty($data['rapor']) &&
empty($data['ktp'])
){

?>

<a href="upload.php">

<div class="menu-card bg-white">

<div class="menu-icon">📄</div>

<h4>Upload Dokumen</h4>

<p class="text-muted">
Upload berkas dan pembayaran.
</p>

</div>

</a>

<?php } else { ?>

<div class="menu-card bg-light">

<div class="menu-icon">✅</div>

<h4>Dokumen Sudah Diupload</h4>

<p class="text-muted">
Dokumen dan pembayaran tersimpan.
</p>

</div>

<?php } ?>

</div>

<!-- HASIL -->

<div class="col-md-4">

<a href="hasil.php">

<div class="menu-card bg-warning text-dark">

<div class="menu-icon">🏆</div>

<h4>Hasil Seleksi</h4>

<p>
Lihat nilai dan pengumuman.
</p>

</div>

</a>

</div>

<!-- JADWAL UJIAN -->

<?php
if(
!empty($data['tanggal']) &&
!empty($data['jam']) &&
$data['status'] != 'lulus'
){
?>

<div class="col-12 d-flex justify-content-center">

<div class="menu-card schedule-card bg-info text-white">

<div class="menu-icon">
📅
</div>

<h4>
Jadwal Ujian
</h4>

<p class="fs-5">
Tanggal :
<b><?php echo $data['tanggal']; ?></b>
</p>

<p class="fs-5">
Jam :
<b><?php echo $data['jam']; ?></b>
</p>

<p class="fs-5">
Lokasi :
<b><?php echo $data['lokasi']; ?></b>
</p>

<p class="fs-5">
Keterangan :
<b><?php echo $data['keterangan']; ?></b>
</p>

</div>

</div>

<?php } ?>


<!-- JADWAL OSPEK -->

<?php
if(
$data['status']=='lulus' &&
!empty($data['tanggal_ospek'])
){
?>

<div class="col-12 d-flex justify-content-center">

<div class="menu-card schedule-card bg-success text-white">

<div class="menu-icon">
🎉
</div>

<h4 class="mb-3">
Jadwal Ospek
</h4>

<p class="fs-5">
Tanggal :
<b><?php echo $data['tanggal_ospek']; ?></b>
</p>

<p class="fs-5">
Lokasi :
<b><?php echo $data['lokasi_ospek']; ?></b>
</p>

<p class="fs-5">
Perlengkapan :
<b><?php echo $data['perlengkapan']; ?></b>
</p>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include '../templates/footer.php'; ?>