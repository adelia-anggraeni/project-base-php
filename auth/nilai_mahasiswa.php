<?php
include '../config/koneksi.php';

// TAMBAH NILAI
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO nilai VALUES (
        '',
        '$_POST[nim]',
        '$_POST[nama]',
        '$_POST[matkul]',
        '$_POST[nilai]'
    )");
    header("Location: nilai_mahasiswa.php");
}

// UPDATE NILAI
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE nilai SET
        nim='$_POST[nim]',
        nama_mahasiswa='$_POST[nama]',
        mata_kuliah='$_POST[matkul]',
        nilai='$_POST[nilai]'
        WHERE id='$_POST[id]'
    ");
    header("Location: nilai_mahasiswa.php");
}

// HAPUS NILAI
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM nilai WHERE id='$_GET[hapus]'");
    header("Location: nilai_mahasiswa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Nilai Mahasiswa</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    padding: 30px;
}

h2 {
    margin-bottom: 15px;
}

.btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.btn-add {
    background: #2f80ed;
    color: white;
    margin-bottom: 15px;
}

.btn-edit {
    background: #f2994a;
    color: white;
}

.btn-hapus {
    background: #eb5757;
    color: white;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

table th {
    background: #2f80ed;
    color: white;
    padding: 10px;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

table tr:hover {
    background: #f1f7ff;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 20px;
    width: 350px;
    border-radius: 10px;
}

.modal-content h3 {
    margin-bottom: 10px;
}

.modal-content input {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
}

</style>

<script>
function bukaModal() {
    document.getElementById("modal").style.display = "flex";
}

function tutupModal() {
    document.getElementById("modal").style.display = "none";
}

function edit(id, nim, nama, matkul, nilai) {
    bukaModal();
    document.getElementById("id").value = id;
    document.getElementById("nim").value = nim;
    document.getElementById("nama").value = nama;
    document.getElementById("matkul").value = matkul;
    document.getElementById("nilai").value = nilai;
    document.getElementById("btnSimpan").name = "update";
}
</script>

</head>
<body>

<h2>📊 Data Nilai Mahasiswa</h2>

<button class="btn btn-add" onclick="bukaModal()">+ Tambah Nilai</button>

<table>
<tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Mata Kuliah</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn, "SELECT * FROM nilai");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nim'] ?></td>
    <td><?= $d['nama_mahasiswa'] ?></td>
    <td><?= $d['mata_kuliah'] ?></td>
    <td><?= $d['nilai'] ?></td>
    <td>
        <button class="btn btn-edit"
            onclick="edit('<?= $d['id'] ?>','<?= $d['nim'] ?>','<?= $d['nama_mahasiswa'] ?>','<?= $d['mata_kuliah'] ?>','<?= $d['nilai'] ?>')">
            Edit
        </button>
        <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">
            <button class="btn btn-hapus">Hapus</button>
        </a>
    </td>
</tr>
<?php } ?>
</table>

<!-- MODAL FORM -->
<div class="modal" id="modal">
<div class="modal-content">
<h3>Form Nilai</h3>

<form method="post">
<input type="hidden" name="id" id="id">

<input type="text" name="nim" id="nim" placeholder="NIM" required>
<input type="text" name="nama" id="nama" placeholder="Nama Mahasiswa" required>
<input type="text" name="matkul" id="matkul" placeholder="Mata Kuliah" required>
<input type="number" name="nilai" id="nilai" placeholder="Nilai" required>

<button class="btn btn-add" name="simpan" id="btnSimpan">Simpan</button>
<button type="button" class="btn" onclick="tutupModal()">Batal</button>
</form>

</div>
</div>

</body>
</html>
