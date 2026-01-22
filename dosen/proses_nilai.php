<?php
session_start();
include "../config/koneksi.php";

$nim = trim($_POST['nim']);
$uts = $_POST['uts'];
$uas = $_POST['uas'];

$nilai_akhir = ($uts + $uas) / 2;

if($nilai_akhir >= 85) $grade="A";
elseif($nilai_akhir >= 75) $grade="B";
elseif($nilai_akhir >= 60) $grade="C";
elseif($nilai_akhir >= 50) $grade="D";
else $grade="E";

$cek = mysqli_query($conn,"SELECT * FROM nilai WHERE nim='$nim'");

if(mysqli_num_rows($cek) > 0){
    mysqli_query($conn,"
        UPDATE nilai 
        SET uts='$uts', uas='$uas', nilai_akhir='$nilai_akhir', grade='$grade'
        WHERE nim='$nim'
    ");
    $_SESSION['notif'] = "Nilai berhasil diperbarui";
} else {
    mysqli_query($conn,"
        INSERT INTO nilai (nim,uts,uas,nilai_akhir,grade)
        VALUES ('$nim','$uts','$uas','$nilai_akhir','$grade')
    ");
    $_SESSION['notif'] = "Nilai berhasil disimpan";
}

header("location:input_nilai.php");
exit;
?>
