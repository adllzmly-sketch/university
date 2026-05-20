<?php

session_start();

include '../config/database.php';
include '../templates/header.php';

$id = $_SESSION['id'];

$query = mysqli_query($conn,

"SELECT

users.nama,
users.email,

pendaftaran.nik,
pendaftaran.no_hp,
pendaftaran.asal_sekolah,
pendaftaran.jurusan,
pendaftaran.status,
pendaftaran.nilai_ujian,

dokumen.foto,
dokumen.ijazah,
dokumen.rapor,
dokumen.ktp,

pembayaran.bukti_bayar

FROM users

LEFT JOIN pendaftaran
ON pendaftaran.user_id = users.id

LEFT JOIN dokumen
ON dokumen.user_id = users.id

LEFT JOIN pembayaran
ON pembayaran.user_id = users.id

WHERE users.id='$id'"

);

$data = mysqli_fetch_assoc($query);

?>

<style>

body{
    background:#f3f0ff;
    font-family:sans-serif;
}

.card-custom{
    border:none;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.title{
    color:#6d28d9;
    font-weight:700;
}

.info-card{
    border:none;
    border-radius:20px;
    padding:25px;
    height:100%;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.file-btn{
    display:block;
    margin-bottom:10px;
    border-radius:12px;
    text-align:left;
}

.result-card{
    border-radius:25px;
    padding:40px;
    text-align:center;
    margin-top:30px;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.table td,
.table th{
    vertical-align:middle;
}

</style>

<div class="container py-5">

<div class="card card-custom p-5">

<h1 class="text-center title mb-5">
🏆 Hasil Seleksi Mahasiswa
</h1>

<?php if($data){ ?>

<div class="row g-4">

<!-- DATA -->

<div class="col-md-6">

<div class="info-card">

<h4 class="text-primary mb-4">
📋 Data Pendaftaran
</h4>

<table class="table">

<tr>
<th>Nama</th>
<td><?php echo $data['nama']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $data['email']; ?></td>
</tr>

<tr>
<th>NIK</th>
<td><?php echo $data['nik']; ?></td>
</tr>

<tr>
<th>No HP</th>
<td><?php echo $data['no_hp']; ?></td>
</tr>

<tr>
<th>Asal Sekolah</th>
<td><?php echo $data['asal_sekolah']; ?></td>
</tr>

<tr>
<th>Jurusan</th>
<td><?php echo $data['jurusan']; ?></td>
</tr>

</table>

</div>

</div>

<!-- DOKUMEN -->

<div class="col-md-6">

<div class="info-card">

<h4 class="text-success mb-4">
📄 Dokumen & Pembayaran
</h4>

<?php if($data['foto']) { ?>
<a href="../assets/uploads/dokumen/<?php echo $data['foto']; ?>"
target="_blank"
class="btn btn-outline-primary file-btn">
📷 Foto
</a>
<?php } ?>

<?php if($data['ijazah']) { ?>
<a href="../assets/uploads/dokumen/<?php echo $data['ijazah']; ?>"
target="_blank"
class="btn btn-outline-success file-btn">
📄 Ijazah
</a>
<?php } ?>

<?php if($data['rapor']) { ?>
<a href="../assets/uploads/dokumen/<?php echo $data['rapor']; ?>"
target="_blank"
class="btn btn-outline-warning file-btn">
📄 Rapor
</a>
<?php } ?>

<?php if($data['ktp']) { ?>
<a href="../assets/uploads/dokumen/<?php echo $data['ktp']; ?>"
target="_blank"
class="btn btn-outline-danger file-btn">
🪪 KTP
</a>
<?php } ?>

<!-- BUKTI BAYAR -->

<?php if(!empty($data['bukti_bayar'])) { ?>

<a
href="../assets/uploads/pembayaran/<?php echo $data['bukti_bayar']; ?>"
target="_blank"
class="btn btn-dark file-btn">

💳 Bukti Pembayaran

</a>

<?php } ?>

<?php

if(
empty($data['foto']) &&
empty($data['ijazah']) &&
empty($data['rapor']) &&
empty($data['ktp']) &&
empty($data['bukti_bayar'])
){

echo "
<span class='text-muted'>
Belum upload dokumen
</span>
";

}

?>

</div>

</div>

</div>

<!-- HASIL -->

<div class="result-card">

<h3 class="mb-3">
📊 Nilai Ujian
</h3>

<h1 class="text-primary mb-4">

<?php
echo !empty($data['nilai_ujian'])
? $data['nilai_ujian']
: "-";
?>

</h1>

<!-- STATUS -->

<h3>
Status Seleksi
</h3>

<h1 class="mt-3">

<?php

$status = $data['status'];

if($status=='pending'){

echo "
<span class='badge bg-secondary p-3 fs-5'>
⏳ Pending
</span>
";

}elseif($status=='lolos_berkas'){

echo "
<span class='badge bg-info p-3 fs-5'>
📄 Lolos Berkas
</span>
";

}elseif($status=='ditolak_berkas'){

echo "
<span class='badge bg-danger p-3 fs-5'>
❌ Ditolak Berkas
</span>
";

}elseif($status=='ujian'){

echo "
<span class='badge bg-primary p-3 fs-5'>
📝 Tahap Ujian
</span>
";

}elseif($status=='lulus'){

echo "
<span class='badge bg-success p-3 fs-4'>
🎉 LULUS
</span>
";

}elseif($status=='tidak_lulus'){

echo "
<span class='badge bg-danger p-3 fs-4'>
❌ TIDAK LULUS
</span>
";

}else{

echo "
<span class='badge bg-warning text-dark p-3 fs-5'>
Belum Ada Status
</span>
";

}

?>

</h1>

<div class="mt-4">

<a href="dashboard.php"
class="btn btn-secondary rounded-pill px-4">

⬅ Kembali

</a>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include '../templates/footer.php'; ?>