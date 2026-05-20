<?php

include '../config/database.php';

$user_id = $_POST['user_id'];
$nilai = $_POST['nilai'];
$hasil = $_POST['hasil'];

$cek = mysqli_query($conn,

"SELECT * FROM ujian
WHERE user_id='$user_id'"

);

if(mysqli_num_rows($cek)>0){

mysqli_query($conn,

"UPDATE ujian SET

nilai='$nilai',
hasil='$hasil'

WHERE user_id='$user_id'"

);

}else{

mysqli_query($conn,

"INSERT INTO ujian(

user_id,
nilai,
hasil

)

VALUES(

'$user_id',
'$nilai',
'$hasil'

)"

);

}

/* update status pendaftaran */

if($hasil=='lulus'){

$status='lulus';

}else{

$status='tidak_lulus';

}

mysqli_query($conn,

"UPDATE pendaftaran
SET status='$status'
WHERE user_id='$user_id'"

);

header("Location: ../admin/ujian.php");

?>