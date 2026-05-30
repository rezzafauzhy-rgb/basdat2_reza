<?php

require '../config/database.php';

$db = getDB();

if(isset($_POST['simpan']))
{
    $kode_mk = $_POST['kode_mk'];
    $nidn = $_POST['nidn'];
    $semester = $_POST['semester'];

    $db->query("
    INSERT INTO kelas
    (kode_mk,nidn,semester)
    VALUES
    (
        '$kode_mk',
        '$nidn',
        '$semester'
    )
    ");

    header("Location: ../pages/kelas.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Tambah Kelas</h2>

<form method="post">

<p>Kode Mata Kuliah</p>
<input type="text" name="kode_mk" required>

<p>NIDN Dosen</p>
<input type="text" name="nidn" required>

<p>Semester</p>
<input type="number" name="semester" required>

<br><br>

<button type="submit" name="simpan">
    Simpan
</button>

</form>

<?php include '../includes/footer.php'; ?>