<?php

include '../config/database.php';
include '../templates/header.php';

$query = mysqli_query($conn,
"SELECT * FROM ospek");

?>

<div class="container py-5">

<h1 class="text-center mb-5">
Informasi OSPEK
</h1>

<div class="row g-4">

<?php while($data = mysqli_fetch_assoc($query)) { ?>

<div class="col-md-4">

<div class="card-custom p-4 h-100">

<h3>
<?php echo $data['judul']; ?>
</h3>

<p>
📅 <?php echo $data['tanggal']; ?>
</p>

<p>
📍 <?php echo $data['lokasi']; ?>
</p>

<p>
<?php echo $data['deskripsi']; ?>
</p>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include '../templates/footer.php'; ?>