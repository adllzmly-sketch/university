<?php

session_start();

include '../templates/header.php';

?>

<div class="container py-5">

<div class="card-custom p-4">

<h2 class="mb-4">
Upload Dokumen
</h2>

<form action="../process/upload_dokumen.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="user_id"
value="<?php echo $_SESSION['id']; ?>">

<div class="mb-3">
<label>Foto</label>
<input type="file"
name="foto"
class="form-control">
</div>

<div class="mb-3">
<label>Ijazah</label>
<input type="file"
name="ijazah"
class="form-control">
</div>

<div class="mb-3">
<label>Rapor</label>
<input type="file"
name="rapor"
class="form-control">
</div>

<div class="mb-3">
<label>KTP</label>
<input type="file"
name="ktp"
class="form-control">
</div>

<div class="mb-3">
<label>Bukti Pembayaran</label>
<input type="file"
name="bukti_bayar"
class="form-control">
</div>

<button class="btn btn-purple">
Upload
</button>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>