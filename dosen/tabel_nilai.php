<html>
    <body>
        <?php
        include '../config/koneksi.php';
        $data=mysqli_query($conn,"SELECT * FROM nilai");
        ?>

        <table border="1">
            <tr>
                 <th>NIM</th><th>Matkul</th><th>Rata</th><th>Grade</th><th>Aksi</th>
            </tr>
            <?php while($d=mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $d['nim'] ?></td>
                <td><?= $d['matkul'] ?></td>
                <td><?= $d['rata'] ?></td>
                <td><?= $d['grade'] ?></td>
                <td>
                    <a href="edit_nilai.php?id=<?= $d['id_nilai'] ?>">Edit</a>
                    <a href="hapus_nilai.php?id=<?= $d['id_nilai'] ?>">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
