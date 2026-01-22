<?php
session_start();
if($_SESSION['role']!='dosen'){
    header("location:../auth/login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Input Nilai</title>
<style>
body{
    font-family:Arial;
    background:#eef2f7;
}
.box{
    width:400px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}
.box h2{
    text-align:center;
}
.box input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ccc;
}
.box button{
    width:100%;
    padding:10px;
    background:#4facfe;
    border:none;
    color:white;
    border-radius:6px;
    font-size:16px;
}
#notif{
    background:#d4edda;
    color:#155724;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
    animation: fade 0.5s;
}

@keyframes fade{
    from{opacity:0;}
    to{opacity:1;}
}

.btn-group{
    margin-top:15px;
    display:flex;
    gap:10px;
}

.btn{
    flex:1;
    text-align:center;
    padding:10px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:14px;
}

.back{
    background:#6c757d;
}

.back:hover{
    background:#5a6268;
}

.logout{
    background:#dc3545;
}

.logout:hover{
    background:#c82333;
}


</style>
</head>

<body>
<div class="box">
<?php
if(isset($_SESSION['notif'])){
    echo "
    <div id='notif'>
        $_SESSION[notif]
    </div>
    ";
    unset($_SESSION['notif']); // HAPUS setelah tampil
}
?>

<h2>Input Nilai Mahasiswa</h2>
<form method="POST" action="proses_nilai.php">
    <input type="text" name="nim" placeholder="NIM" required>
    <input type="number" name="uts" placeholder="Nilai UTS" required>
    <input type="number" name="uas" placeholder="Nilai UAS" required>
    <button type="submit">Simpan Nilai</button>

<div class="btn-group">
    <a href="dashboard.php" class="btn back">Kembali ke Dashboard</a>
    <a href="../auth/logout.php" class="btn logout">Logout</a>
</div>

</form>
</div>
<script>
setTimeout(()=>{
    const notif=document.getElementById('notif');
    if(notif) notif.style.display='none';
},3000);
</script>

</body>
</html>
