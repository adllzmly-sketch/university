<?php

include '../config/database.php';

$id = $_POST['id'];
$hasil = $_POST['hasil'];

$query = mysqli_query($conn,

"UPDATE ujian

SET hasil='$hasil'

WHERE id='$id'"

);

if($query){

header("Location: ../admin/pengumuman.php");

}

?>