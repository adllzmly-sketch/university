<?php

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,

"SELECT users.nama, pembayaran.*

FROM pembayaran

JOIN users
ON pembayaran.user_id = users.id"

);

?>

<div class="container py-5">

<div class="card-custom p-4">

<h2 class="mb-4">
Data Pembayaran
</h2>

<table class="table table-light table-bordered">

<tr>

<th>Nama</th>
<th>Jumlah</th>
<th>Status</th>
<th>Bukti</th>

</tr>

<?php while($data = mysqli_fetch_assoc($query)) { ?>

<tr>

<td>
<?php echo $data['nama']; ?>
</td>

<td>
Rp <?php echo number_format($data['jumlah']); ?>
</td>

<td>
<?php echo $data['status']; ?>
</td>

<td>

<a href="../assets/uploads/pembayaran/<?php echo $data['bukti_bayar']; ?>"
target="_blank"
class="btn btn-primary btn-sm">

Lihat

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include '../templates/footer.php'; ?>