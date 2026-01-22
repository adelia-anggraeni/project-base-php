<?php
session_start();
if (!isset($_SESSION['nim'])) {
    header("Location: ../auth/login_mahasiswa.php");
    exit;
}

include '../config/koneksi.php';
$nim = $_SESSION['nim'];

function grade($n){
    if ($n >= 85) return 'A';
    elseif ($n >= 70) return 'B';
    elseif ($n >= 55) return 'C';
    elseif ($n >= 40) return 'D';
    else return 'E';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nilai Saya</title>

<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0}
.header{background:#11998e;color:#fff;padding:20px;text-align:center}
.container{padding:30px}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.15)}
table{width:100%;border-collapse:collapse;margin-top:15px}
th{background:#11998e;color:#fff;padding:10px}
td{padding:10px;text-align:center;border-bottom:1px solid #eee}
.grade{padding:4px 10px;border-radius:10px;color:#fff;font-weight:bold}
.A{background:#27ae60}.B{background:#2980b9}.C{background:#f1c40f;color:#000}
.D{background:#e67e22}.E{background:#e74c3c}
</style>

</head>
<body>

<div class="header">
<h1>📄 Nilai Saya</h1>
<p><?= $_SESSION['nama'] ?> (<?= $nim ?>)</p>
</div>

<div class="container">
<div class="card">

<table>
<tr>
<th>No</th><th>Mata Kuliah</th><th>Nilai</th><th>Grade</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM nilai WHERE nim='$nim'");
while($d=mysqli_fetch_assoc($q)){
$g=grade($d['nilai']);
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['mata_kuliah'] ?></td>
<td><?= $d['nilai'] ?></td>
<td><span class="grade <?= $g ?>"><?= $g ?></span></td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>
