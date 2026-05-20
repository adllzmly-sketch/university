<?php

include '../config/database.php';

$user_id = $_POST['user_id'];
$nik = $_POST['nik'];
$alamat = $_POST['alamat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$no_hp = $_POST['no_hp'];
$asal = $_POST['asal_sekolah'];
$jurusan = $_POST['jurusan'];

$query = mysqli_query($conn,

"INSERT INTO pendaftaran
(
user_id,
nik,
alamat,
tanggal_lahir,
no_hp,
asal_sekolah,
jurusan
)

VALUES

(
'$user_id',
'$nik',
'$alamat',
'$tanggal_lahir',
'$no_hp',
'$asal',
'$jurusan'
)"

);

if($query){

header("Location: ../mahasiswa/dashboard.php");

}

?>