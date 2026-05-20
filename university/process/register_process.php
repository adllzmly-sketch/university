<?php

include '../config/database.php';

$nama = $_POST['nama'];
$email = $_POST['email'];

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$query = mysqli_query($conn,

"INSERT INTO users
(nama,email,password)

VALUES

('$nama','$email','$password')"

);

if($query){

header("Location: ../mahasiswa/dashboard.php");

}

?>