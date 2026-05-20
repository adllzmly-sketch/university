<?php

session_start();

include '../config/database.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,

"SELECT * FROM users
WHERE email='$email'"

);

$data = mysqli_fetch_assoc($query);

if($data){

if(password_verify(
$password,
$data['password']
)){

$_SESSION['id'] = $data['id'];
$_SESSION['nama'] = $data['nama'];
$_SESSION['role'] = $data['role'];

if($data['role'] == 'admin'){

header('Location: ../admin/dashboard.php');

}else{

header('Location: ../mahasiswa/dashboard.php');

}

}else{

echo "Password salah";

}

}else{

echo "Email tidak ditemukan";

}

?>