<?php

require '../config/database.php';

$db = getDB();

if(isset($_POST['simpan']))
{
    $nidn = $_POST['nidn'];
    $nama_dosen = $_POST['nama_dosen'];
    $prodi = $_POST['prodi'];

    $db->query("
    INSERT INTO dosen
    (nidn,nama_dosen,prodi)
    VALUES
    (
        '$nidn',
        '$nama_dosen',
        '$prodi'
    )
    ");

    header("Location: ../pages/dosen.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Tambah Dosen</h2>

<form method="post">

<p>NIDN</p>
<input type="text" name="nidn" required>

<p>Nama Dosen</p>
<input type="text" name="nama_dosen" required>

<p>Prodi</p>
<input type="text" name="prodi" required>

<br><br>

<button type="submit" name="simpan">
    Simpan
</button>

</form>

<?php include '../includes/footer.php'; ?>