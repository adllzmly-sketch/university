<?php

include '../config/database.php';

$user_id = $_POST['user_id'];
$jumlah = $_POST['jumlah'];

$bukti = $_FILES['bukti_bayar']['name'];

move_uploaded_file(
$_FILES['bukti_bayar']['tmp_name'],
"../assets/uploads/pembayaran/$bukti"
);

$query = mysqli_query($conn,

"INSERT INTO pembayaran
(user_id,bukti_bayar,jumlah)

VALUES

('$user_id','$bukti','$jumlah')"

);

if($query){

header("Location: ../mahasiswa/dashboard.php");

}

?>