<?php

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,

"SELECT users.nama, ujian.*

FROM ujian

JOIN users
ON ujian.user_id = users.id"

);

?>

<div class="container py-5">

<div class="card-custom p-4">

<h2 class="mb-4">
Pengumuman Kelulusan
</h2>

<table class="table table-light table-bordered">

<tr>

<th>Nama</th>
<th>Nilai</th>
<th>Hasil</th>
<th>Aksi</th>

</tr>

<?php while($data = mysqli_fetch_assoc($query)) { ?>

<tr>

<td>
<?php echo $data['nama']; ?>
</td>

<td>
<?php echo $data['nilai']; ?>
</td>

<td>
<?php echo $data['hasil']; ?>
</td>

<td>

<form action="../process/pengumuman_process.php"
method="POST">

<input type="hidden"
name="id"
value="<?php echo $data['id']; ?>">

<select name="hasil"
class="form-select mb-2">

<option value="lulus">
Lulus
</option>

<option value="tidak_lulus">
Tidak Lulus
</option>

</select>

<button class="btn btn-success btn-sm">
Update
</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include '../templates/footer.php'; ?>