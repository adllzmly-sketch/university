<?php

include '../config/database.php';

$user_id = $_POST['user_id'];
$tanggal = $_POST['tanggal'];
$jam = $_POST['jam'];
$lokasi = $_POST['lokasi'];
$keterangan = $_POST['keterangan'];

$cek = mysqli_query($conn,

"SELECT * FROM jadwal_ujian
WHERE id='$user_id'"

);

if(mysqli_num_rows($cek)>0){

mysqli_query($conn,

"UPDATE jadwal_ujian SET

tanggal='$tanggal',
jam='$jam',
lokasi='$lokasi',
keterangan='$keterangan'

WHERE id='$user_id'"

);

}else{

mysqli_query($conn,

"INSERT INTO jadwal_ujian(

id,
tanggal,
jam,
lokasi,
keterangan

)

VALUES(

'$user_id',
'$tanggal',
'$jam',
'$lokasi',
'$keterangan'

)"

);

}

header("Location: ../admin/jadwal_ujian.php");

?>