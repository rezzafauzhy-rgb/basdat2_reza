<?php

require '../config/database.php';

$db = getDB();

if(isset($_POST['simpan']))
{
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks = $_POST['sks'];

    $db->query("
    INSERT INTO mata_kuliah
    (kode_mk,nama_mk,sks)
    VALUES
    (
        '$kode_mk',
        '$nama_mk',
        '$sks'
    )
    ");

    header("Location: ../pages/matkul.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Tambah Mata Kuliah</h2>

<form method="post">

<p>Kode Mata Kuliah</p>
<input type="text" name="kode_mk" required>

<p>Nama Mata Kuliah</p>
<input type="text" name="nama_mk" required>

<p>SKS</p>
<input type="number" name="sks" required>

<br><br>

<button type="submit" name="simpan">
    Simpan
</button>

</form>

<?php include '../includes/footer.php'; ?>