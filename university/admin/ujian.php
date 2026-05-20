<?php

session_start();

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,

"SELECT

users.id,
users.nama,
pendaftaran.jurusan,

ujian.nilai,
ujian.hasil

FROM users

LEFT JOIN pendaftaran
ON pendaftaran.user_id = users.id

LEFT JOIN ujian
ON ujian.user_id = users.id

WHERE users.role='mahasiswa'

ORDER BY users.nama ASC"

);

?>
<style>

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


<div class="container py-5">

<div class="card p-4 shadow rounded-4">

<h2 class="mb-4">
📝 Nilai Ujian Mahasiswa
</h2>

<table class="table table-bordered table-hover">

<tr>

<th>Nama</th>
<th>Jurusan</th>
<th>Nilai</th>
<th>Hasil</th>
<th>Aksi</th>

</tr>

<?php while($data=mysqli_fetch_assoc($query)){ ?>

<tr>

<form
action="../process/ujian_process.php"
method="POST">

<input
type="hidden"
name="user_id"
value="<?php echo $data['id']; ?>">

<td>
<?php echo $data['nama']; ?>
</td>

<td>
<?php echo $data['jurusan']; ?>
</td>

<td>

<input
type="number"
name="nilai"
value="<?php echo $data['nilai']; ?>"
class="form-control"
required>

</td>

<td>

<select
name="hasil"
class="form-select">

<option value="lulus"
<?php if($data['hasil']=='lulus') echo 'selected'; ?>>
Lulus
</option>

<option value="tidak_lulus"
<?php if($data['hasil']=='tidak_lulus') echo 'selected'; ?>>
Tidak Lulus
</option>

</select>

</td>

<td>

<button
class="btn btn-success btn-sm">

💾 Simpan

</button>

</td>

</form>

</tr>

<?php } ?>

</table>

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