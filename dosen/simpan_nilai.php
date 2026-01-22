<html>
    <body>
        <?php
        include '../config/koneksi.php';

        $tugas=$_POST['tugas'];
        $uts=$_POST['uts'];
        $uas=$_POST['uas'];
        $rata=($tugas+$uts+$uas)/3;

        $grade = ($rata>=85)?"A":(($rata>=70)?"B":(($rata>=60)?"C":"D"));

        mysqli_query($conn,"INSERT INTO nilai VALUES(
        '', '$_POST[nim]', '$_POST[matkul]', '$tugas', '$uts', '$uas', '$rata', '$grade')");
        header("Location:tabel_nilai.php");
        ?>
    </body>
</html>
