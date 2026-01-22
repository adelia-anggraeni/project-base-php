<?php
include "../config/koneksi.php";
?>
<h2>Lihat Nilai</h2>

<form method="POST">
    Masukkan NIM <br>
    <input type="text" name="nim" required>
    <button type="submit">Lihat</button>
</form>

<?php
if(isset($_POST['nim'])){
    $nim = $_POST['nim'];
    $q = mysqli_query($conn,"SELECT * FROM nilai WHERE nim='$nim'");
    $d = mysqli_fetch_assoc($q);

    if($d){
        echo "
        <p>UTS : $d[uts]</p>
        <p>UAS : $d[uas]</p>
        <p>Nilai Akhir : $d[nilai_akhir]</p>
        <p>Grade : $d[grade]</p>
        ";
    } else {
        echo "Data tidak ditemukan";
    }
}
?>
