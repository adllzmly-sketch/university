<?php

session_start();

if($_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
}

include '../config/database.php';
include '../templates/header.php';

/* TOTAL */

$total_mahasiswa = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM users
WHERE role='mahasiswa'")
);

$total_daftar = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM pendaftaran")
);

$total_lulus = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='lulus'")
);

$total_ujian = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM jadwal_ujian")
);

?>

<style>

body{
    background:#f5f3ff;
    font-family:sans-serif;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(
        180deg,
        #4c1d95,
        #6d28d9
    );
    position:fixed;
    left:0;
    top:0;
    padding:30px 20px;
    color:white;
}

.sidebar h3{
    margin-bottom:35px;
    font-weight:700;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px;
    border-radius:15px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
    transform:translateX(5px);
}

/* MAIN */

.main{
    margin-left:280px;
    padding:35px;
}

/* TOP */

.topbar{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    margin-bottom:35px;
}

/* CARD STATS */

.stat-card{
    border:none;
    border-radius:28px;
    padding:30px;
    color:white;
    position:relative;
    overflow:hidden;
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-8px);
}

.bg1{
    background:linear-gradient(135deg,#7c3aed,#a855f7);
}

.bg2{
    background:linear-gradient(135deg,#2563eb,#60a5fa);
}

.bg3{
    background:linear-gradient(135deg,#059669,#34d399);
}

.bg4{
    background:linear-gradient(135deg,#ea580c,#fb923c);
}

.icon{
    position:absolute;
    right:20px;
    bottom:5px;
    font-size:60px;
    opacity:.2;
}

/* MENU */

.menu-box{
    background:white;
    border-radius:30px;
    padding:35px;
    margin-top:40px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.menu-card{
    border:none;
    border-radius:25px;
    padding:35px;
    text-align:center;
    transition:.3s;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    height:100%;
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

.topbar{
    background:white;
    padding:20px 25px;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    margin-bottom:35px;
}

</style>

<!-- SIDEBAR -->

<div class="sidebar">

<h3>
🎓 Admin Panel
</h3>

<a href="dashboard.php">
📊 Dashboard
</a>

<a href="mahasiswa.php">
👨‍🎓 Mahasiswa
</a>

<a href="jadwal_ujian.php">
📅 Jadwal Ujian
</a>

<a href="ujian.php">
📝 Nilai Ujian
</a>

<a href="ospek.php">
🎉 OSPEK
</a>

<a href="../logout.php">
🚪 Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar d-flex
justify-content-between
align-items-center">

<div>

<h2 class="fw-bold mb-0">
    Dashboard Admin
</h2>

<div class="fw-bold text-dark"
style="font-size:22px; margin-top:-5px;">

    Selamat Datang,
    <span style="color:#6D28D9;">
        <?php echo $_SESSION['nama']; ?>
    </span> 👋

</div>

</div>

<img
src="https://ui-avatars.com/api/?name=Admin&background=6D28D9&color=fff"
class="rounded-circle"
width="55"
height="55">

</div>

<!-- STATS -->

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card bg1">

<h5>Total Mahasiswa</h5>

<h1 class="fw-bold mt-3">
<?php echo $total_mahasiswa; ?>
</h1>

<div class="icon">
👨‍🎓
</div>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg2">

<h5>Total Pendaftaran</h5>

<h1 class="fw-bold mt-3">
<?php echo $total_daftar; ?>
</h1>

<div class="icon">
📋
</div>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg3">

<h5>Mahasiswa Lulus</h5>

<h1 class="fw-bold mt-3">
<?php echo $total_lulus; ?>
</h1>

<div class="icon">
🏆
</div>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg4">

<h5>Jadwal Ujian</h5>

<h1 class="fw-bold mt-3">
<?php echo $total_ujian; ?>
</h1>

<div class="icon">
📅
</div>

</div>

</div>

</div>

<!-- QUICK MENU -->

<div class="menu-box">

<h3 class="fw-bold mb-4">
⚡ Menu Admin
</h3>

<div class="row g-4">

<div class="col-md-3">

<a href="mahasiswa.php">

<div class="menu-card bg-light">

<div class="menu-icon">
👨‍🎓
</div>

<h5>
Data Mahasiswa
</h5>

</div>

</a>

</div>

<div class="col-md-3">

<a href="jadwal_ujian.php">

<div class="menu-card bg-light">

<div class="menu-icon">
📅
</div>

<h5>
Jadwal Ujian
</h5>

</div>

</a>

</div>

<div class="col-md-3">

<a href="ujian.php">

<div class="menu-card bg-light">

<div class="menu-icon">
📝
</div>

<h5>
Nilai Ujian
</h5>

</div>

</a>

</div>

<div class="col-md-3">

<a href="ospek.php">

<div class="menu-card bg-light">

<div class="menu-icon">
🎉
</div>

<h5>
Data OSPEK
</h5>

</div>

</a>

</div>

</div>

</div>

</div>

<?php include '../templates/footer.php'; ?>