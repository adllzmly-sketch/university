<?php

session_start();

include '../config/database.php';

error_reporting(E_ALL);
ini_set('display_errors',1);

$user_id = $_SESSION['id'];

$foto = $_FILES['foto']['name'];
$ijazah = $_FILES['ijazah']['name'];
$rapor = $_FILES['rapor']['name'];
$ktp = $_FILES['ktp']['name'];
$bukti_bayar = $_FILES['bukti_bayar']['name'];

$tmp_foto = $_FILES['foto']['tmp_name'];
$tmp_ijazah = $_FILES['ijazah']['tmp_name'];
$tmp_rapor = $_FILES['rapor']['tmp_name'];
$tmp_ktp = $_FILES['ktp']['tmp_name'];
$tmp_bukti = $_FILES['bukti_bayar']['tmp_name'];

move_uploaded_file(
$tmp_foto,
"../assets/uploads/dokumen/".$foto
);

move_uploaded_file(
$tmp_ijazah,
"../assets/uploads/dokumen/".$ijazah
);

move_uploaded_file(
$tmp_rapor,
"../assets/uploads/dokumen/".$rapor
);

move_uploaded_file(
$tmp_ktp,
"../assets/uploads/dokumen/".$ktp
);

move_uploaded_file(
$tmp_bukti,
"../assets/uploads/pembayaran/".$bukti_bayar
);

$q1 = mysqli_query($conn,

"INSERT INTO dokumen(

user_id,
foto,
ijazah,
rapor,
ktp

)

VALUES(

'$user_id',
'$foto',
'$ijazah',
'$rapor',
'$ktp'

)"

);

if(!$q1){
    die("Dokumen Error : ".mysqli_error($conn));
}

$q2 = mysqli_query($conn,

"INSERT INTO pembayaran(

user_id,
bukti_bayar,
status

)

VALUES(

'$user_id',
'$bukti_bayar',
'pending'

)"

);

if(!$q2){
    die("Pembayaran Error : ".mysqli_error($conn));
}

header("Location: ../mahasiswa/dashboard.php");

?>