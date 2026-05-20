<?php

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,
"SELECT * FROM ospek ORDER BY id DESC");

?>

<div class="container py-5">

<div class="card p-4 shadow rounded-4">

<h2 class="mb-4">
🎉 Data OSPEK
</h2>

<form method="POST">

<div class="mb-3">
<label>Judul</label>
<input
type="text"
name="judul"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input
type="date"
name="tanggal"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Lokasi</label>
<input
type="text"
name="lokasi"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Perlengkapan</label>
<textarea
name="perlengkapan"
class="form-control"
rows="3"
placeholder="Contoh : Baju putih, ID Card, alat tulis"
required></textarea>
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea
name="deskripsi"
class="form-control"
rows="3"></textarea>
</div>

<button
name="simpan"
class="btn btn-success">

Tambah OSPEK

</button>

</form>

<hr>

<table class="table table-bordered table-hover">

<tr>

<th>Judul</th>
<th>Tanggal</th>
<th>Lokasi</th>
<th>Perlengkapan</th>

</tr>

<?php while($data = mysqli_fetch_assoc($query)) { ?>

<tr>

<td>
<?php echo $data['judul']; ?>
</td>

<td>
<?php echo $data['tanggal']; ?>
</td>

<td>
<?php echo $data['lokasi']; ?>
</td>

<td>
<?php echo $data['perlengkapan']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php

if(isset($_POST['simpan'])){

$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];
$lokasi = $_POST['lokasi'];
$perlengkapan = $_POST['perlengkapan'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn,

"INSERT INTO ospek
(
judul,
tanggal,
lokasi,
perlengkapan,
deskripsi
)

VALUES
(
'$judul',
'$tanggal',
'$lokasi',
'$perlengkapan',
'$deskripsi'
)"

);

echo "
<script>
window.location='ospek.php';
</script>
";

}

?>

<?php include '../templates/footer.php'; ?>