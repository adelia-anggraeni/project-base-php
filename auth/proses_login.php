<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM user WHERE username='$username' AND password='$password'"
);

/* CEK QUERY */
if(!$query){
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['role'] = $data['role'];

    if($data['role'] == 'dosen'){
        header("location:../dosen/dashboard.php");
    } else {
        header("location:../mahasiswa/dashboard.php");
    }
} else {
    echo "Username atau password salah";
}
?>
