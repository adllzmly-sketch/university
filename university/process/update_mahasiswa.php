<?php

include '../config/database.php';

$id = $_POST['id'];

$status = $_POST['status'];

$nilai =
$_POST['nilai_ujian'];

$pembayaran =
$_POST['pembayaran'];

mysqli_query($conn,

"UPDATE pendaftaran SET

status='$status',
nilai_ujian='$nilai'

WHERE id='$id'"

);

$user = mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT user_id
FROM pendaftaran
WHERE id='$id'")

);

$user_id = $user['user_id'];

mysqli_query($conn,

"UPDATE pembayaran SET

status='$pembayaran'

WHERE user_id='$user_id'"

);

header("Location: ../admin/mahasiswa.php");

?>