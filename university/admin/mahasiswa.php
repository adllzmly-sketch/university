<?php

session_start();

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,

"SELECT

users.id as userId,
users.nama,
users.email,

pendaftaran.id,
pendaftaran.jurusan,
pendaftaran.nilai_ujian,
pendaftaran.status,

dokumen.foto,
dokumen.ijazah,
dokumen.rapor,
dokumen.ktp,

pembayaran.bukti_bayar,
pembayaran.status as status_pembayaran

FROM users

LEFT JOIN pendaftaran
ON pendaftaran.user_id = users.id

LEFT JOIN dokumen
ON dokumen.user_id = users.id

LEFT JOIN pembayaran
ON pembayaran.user_id = users.id

WHERE users.role='mahasiswa'

ORDER BY users.id DESC"

);

?>

<style>

body{
    background:#f3f0ff;
    min-height:100vh;
    font-family:sans-serif;
}

/* CONTAINER */

.container{
    max-width:1400px;
}

/* CARD */

.card-custom{
    background:white;
    border:none;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* TITLE */

.page-title{
    color:#6d28d9;
    font-weight:700;
}

/* TABLE */

.table{
    border-radius:20px;
    overflow:hidden;
}

.table th{
    background:#6d28d9;
    color:white;
    text-align:center;
    vertical-align:middle;
    border:none;
}

.table td{
    vertical-align:middle;
}

.table-hover tbody tr:hover{
    background:#f5f3ff;
    transition:.3s;
}

/* BUTTON UPDATE */

.btn-update{
    background:#6d28d9;
    color:white;
    border:none;
    border-radius:10px;
    padding:8px 15px;
}

.btn-update:hover{
    background:#5b21b6;
    color:white;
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

/* FILE */

.file-link{
    text-decoration:none;
    color:#6d28d9;
    font-weight:600;
    display:block;
    margin-bottom:7px;
}

.file-link:hover{
    color:#4c1d95;
}

/* INPUT */

.form-select,
.form-control{
    border-radius:12px;
    border:1px solid #ddd6fe;
}

.form-select:focus,
.form-control:focus{
    border-color:#7c3aed;
    box-shadow:0 0 0 0.15rem rgba(124,58,237,.2);
}

/* BADGE */

.badge{
    border-radius:10px;
    padding:8px 12px;
}

</style>

<div class="container py-5">

<div class="card card-custom p-4">

<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="page-title mb-1">
👨‍🎓 Data Mahasiswa
</h2>

<p class="text-muted mb-0">
Kelola data mahasiswa dan status seleksi
</p>

</div>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<tr>

<th>Mahasiswa</th>
<th>Jurusan</th>
<th>Dokumen</th>
<th>Pembayaran</th>
<th>Status</th>
<th>Nilai</th>
<th>Aksi</th>

</tr>

<?php while($data=mysqli_fetch_assoc($query)){ ?>

<tr>

<form
action="../process/update_mahasiswa.php"
method="POST">

<input
type="hidden"
name="id"
value="<?php echo $data['id']; ?>">

<!-- MAHASISWA -->

<td width="220">

<b>
<?php echo $data['nama']; ?>
</b>

<br>

<small class="text-muted">
<?php echo $data['email']; ?>
</small>

</td>

<!-- JURUSAN -->

<td>

<?php

if(!empty($data['jurusan'])){

echo $data['jurusan'];

}else{

echo "<span class='text-muted'>Belum Isi</span>";

}

?>

</td>

<!-- DOKUMEN -->

<td width="200">

<?php if($data['foto']){ ?>
<a href="../assets/uploads/dokumen/<?php echo $data['foto']; ?>"
target="_blank"
class="file-link">
📷 Foto
</a>
<?php } ?>

<?php if($data['ijazah']){ ?>
<a href="../assets/uploads/dokumen/<?php echo $data['ijazah']; ?>"
target="_blank"
class="file-link">
📄 Ijazah
</a>
<?php } ?>

<?php if($data['rapor']){ ?>
<a href="../assets/uploads/dokumen/<?php echo $data['rapor']; ?>"
target="_blank"
class="file-link">
📘 Rapor
</a>
<?php } ?>

<?php if($data['ktp']){ ?>
<a href="../assets/uploads/dokumen/<?php echo $data['ktp']; ?>"
target="_blank"
class="file-link">
🪪 KTP
</a>
<?php } ?>

</td>

<!-- PEMBAYARAN -->

<td>

<?php if($data['bukti_bayar']){ ?>

<a href="../assets/uploads/pembayaran/<?php echo $data['bukti_bayar']; ?>"
target="_blank"
class="btn btn-dark btn-sm mb-2">

💳 Bukti

</a>

<?php } else { ?>

<span class="badge bg-secondary">
Belum Upload
</span>

<?php } ?>

</td>

<!-- STATUS -->

<td>

<select
name="status"
class="form-select form-select-sm">

<option value="pending"
<?php if($data['status']=='pending') echo 'selected'; ?>>
Pending
</option>

<option value="ujian"
<?php if($data['status']=='ujian') echo 'selected'; ?>>
Ujian
</option>

<option value="lulus"
<?php if($data['status']=='lulus') echo 'selected'; ?>>
Lulus
</option>

<option value="tidak_lulus"
<?php if($data['status']=='tidak_lulus') echo 'selected'; ?>>
Tidak Lulus
</option>

</select>

</td>

<!-- NILAI -->

<td>

<input
type="number"
name="nilai_ujian"
value="<?php echo $data['nilai_ujian']; ?>"
class="form-control form-control-sm">

</td>

<!-- AKSI -->

<td>

<button class="btn btn-update w-100">

💾 Update

</button>

</td>

</form>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- BUTTON KEMBALI -->

<div class="mt-4 text-end">

<a href="dashboard.php"
class="btn btn-back">

⬅ Kembali ke Dashboard

</a>

</div>

</div>

<?php include '../templates/footer.php'; ?>