<?php

session_start();

include '../templates/header.php';

?>

<div class="container py-5">

<div class="card-custom p-4">

<h2 class="mb-4">
Form Pendaftaran
</h2>

<form action="../process/pendaftaran_process.php"
method="POST">

<input type="hidden"
name="user_id"
value="<?php echo $_SESSION['id']; ?>">

<div class="mb-3">
<label>NIK</label>
<input type="text"
name="nik"
class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Tanggal Lahir</label>
<input type="date"
name="tanggal_lahir"
class="form-control">
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text"
name="no_hp"
class="form-control">
</div>

<div class="mb-3">
<label>Asal Sekolah</label>
<input type="text"
name="asal_sekolah"
class="form-control">
</div>

<div class="mb-3">
<label>Jurusan</label>
<input type="text"
name="jurusan"
class="form-control">
</div>

<button class="btn btn-purple">
Simpan
</button>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>