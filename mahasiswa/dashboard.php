<?php
session_start();
if($_SESSION['role']!='mahasiswa'){
    header("location:../auth/login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Mahasiswa</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#f0f3f8;
}
.header{
    background:#00c6ff;
    color:white;
    padding:15px;
    font-size:20px;
}
.container{
    padding:20px;
}
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}
.card a{
    display:inline-block;
    padding:10px 15px;
    background:#4facfe;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>
<div class="header">Dashboard Mahasiswa</div>

<div class="container">
<div class="card">
<h3>Selamat Datang Mahasiswa 🎓</h3>
<p>Silakan lihat nilai akademik Anda</p>
<a href="lihat_nilai.php">Lihat Nilai</a>
<a href="../auth/logout.php">Logout</a>
</div>
</div>
</body>
</html>
