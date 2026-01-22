<?php
session_start();
if($_SESSION['role']!='dosen'){
    header("location:../auth/login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Dosen</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}
.header{
    background:#4facfe;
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
    margin-bottom:20px;
}
.menu a{
    display:inline-block;
    padding:10px 15px;
    margin-right:10px;
    background:#00c6ff;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
.menu a:hover{
    background:#4facfe;
}
</style>
</head>

<body>
<div class="header">Dashboard Dosen</div>

<div class="container">
    <div class="card">
        <h3>Selamat Datang, Dosen 👨‍🏫</h3>
        <p>Silakan kelola nilai mahasiswa</p>
    </div>

    <div class="card menu">
        <a href="input_nilai.php">Input Nilai</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>
</body>
</html>
