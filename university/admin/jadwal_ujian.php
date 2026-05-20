<?php

session_start();

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,

"SELECT

users.id,
users.nama,

pendaftaran.jurusan,

jadwal_ujian.tanggal,
jadwal_ujian.jam,
jadwal_ujian.lokasi,
jadwal_ujian.keterangan

FROM users

LEFT JOIN pendaftaran
ON pendaftaran.user_id = users.id

LEFT JOIN jadwal_ujian
ON jadwal_ujian.id = users.id

WHERE users.role='mahasiswa'"

);

if(!$query){
    die(mysqli_error($conn));
}

?>

<style>

.card-custom{
    border:none;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table th{
    background:#6d28d9;
    color:white;
    text-align:center;
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
}

<style>

.card-custom{
    border:none;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table th{
    background:#6d28d9;
    color:white;
    text-align:center;
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
}

/* BUTTON KEMBALI */

.btn-back{
    background:#ede9fe;
    color:#5b21b6;
    border-radius:12px;
    font-weight:600;
    padding:8px 16px;
    border:none;
}

.btn-back:hover{
    background:#ddd6fe;
    color:#4c1d95;
}

</style>

</style>

<div class="container py-5">

<div class="card card-custom p-4">

<h2 class="mb-4 fw-bold">
📅 Jadwal Ujian Mahasiswa
</h2>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<tr>

<th>Mahasiswa</th>
<th>Jurusan</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>Aksi</th>

</tr>

<?php while($data = mysqli_fetch_assoc($query)){ ?>

<tr>

<form
action="../process/jadwal_process.php"
method="POST">

<input
type="hidden"
name="user_id"
value="<?php echo $data['id']; ?>">

<td>

<b>
<?php echo $data['nama']; ?>
</b>

</td>

<td>

<?php

if(!empty($data['jurusan'])){
    echo $data['jurusan'];
}else{
    echo "<span class='text-muted'>Belum daftar</span>";
}

?>

</td>

<td>

<input
type="date"
name="tanggal"
value="<?php echo $data['tanggal']; ?>"
class="form-control">

</td>

<td>

<input
type="time"
name="jam"
value="<?php echo $data['jam']; ?>"
class="form-control">

</td>

<td>

<input
type="text"
name="lokasi"
value="<?php echo $data['lokasi']; ?>"
class="form-control"
placeholder="Lokasi ujian">

</td>

<td>

<input
type="text"
name="keterangan"
value="<?php echo $data['keterangan']; ?>"
class="form-control"
placeholder="Contoh: Gelombang 1">

</td>

<td>

<button
class="btn btn-primary btn-sm">

💾 Simpan

</button>

</td>

</form>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<!-- BUTTON KEMBALI -->

<div class="mt-4 d-flex justify-content-end"
style="padding-right:110px;">

<a href="dashboard.php"
class="btn btn-back">

⬅ Kembali ke Dashboard

</a>

</div>

<?php include '../templates/footer.php'; ?>