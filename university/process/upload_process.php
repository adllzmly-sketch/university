<?php

include '../config/database.php';

$user_id = $_POST['user_id'];

$foto = $_FILES['foto']['name'];
$ijazah = $_FILES['ijazah']['name'];
$rapor = $_FILES['rapor']['name'];
$ktp = $_FILES['ktp']['name'];

move_uploaded_file(
$_FILES['foto']['tmp_name'],
"../assets/uploads/dokumen/$foto"
);

move_uploaded_file(
$_FILES['ijazah']['tmp_name'],
"../assets/uploads/dokumen/$ijazah"
);

move_uploaded_file(
$_FILES['rapor']['tmp_name'],
"../assets/uploads/dokumen/$rapor"
);

move_uploaded_file(
$_FILES['ktp']['tmp_name'],
"../assets/uploads/dokumen/$ktp"
);

$query = mysqli_query($conn,

"INSERT INTO dokumen
(user_id,foto,ijazah,rapor,ktp)

VALUES

('$user_id','$foto','$ijazah','$rapor','$ktp')"

);

if($query){

header("Location: ../mahasiswa/dashboard.php");

}

?>