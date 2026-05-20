<?php

session_start();

include '../templates/header.php';

?>

<div class="container py-5">

<div class="card-custom p-4">

<h2 class="mb-4">
Pembayaran
</h2>

<form action="../process/pembayaran_process.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="user_id"
value="<?php echo $_SESSION['id']; ?>">

<div class="mb-3">
<label>Jumlah</label>
<input type="number"
name="jumlah"
class="form-control">
</div>

<div class="mb-3">
<label>Bukti Bayar</label>
<input type="file"
name="bukti_bayar"
class="form-control">
</div>

<button class="btn btn-purple">
Upload Pembayaran
</button>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>