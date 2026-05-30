<?php

require '../config/database.php';

$db = getDB();

$nim = $_GET['nim'];

$data = $db->query("
SELECT *
FROM mahasiswa
WHERE nim='$nim'
")->fetch_assoc();

if(isset($_POST['update']))
{

    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    $db->query("
    UPDATE mahasiswa
    SET
    nama='$nama',
    prodi='$prodi'
    WHERE nim='$nim'
    ");

    header("Location: ../pages/mahasiswa.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Edit Mahasiswa</h2>

<form method="post">

<p>NIM</p>
<input type="text"
       value="<?= $data['nim']; ?>"
       readonly>

<p>Nama</p>
<input type="text"
       name="nama"
       value="<?= $data['nama']; ?>">

<p>Prodi</p>
<input type="text"
       name="prodi"
       value="<?= $data['prodi']; ?>">

<br><br>

<button type="submit" name="update">
    Update
</button>

</form>

<?php include '../includes/footer.php'; ?>