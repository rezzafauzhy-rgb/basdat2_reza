<?php

require '../config/database.php';

$db = getDB();

$nidn = $_GET['nidn'];

$data = $db->query("
SELECT *
FROM dosen
WHERE nidn='$nidn'
")->fetch_assoc();

if(isset($_POST['update']))
{
    $nama_dosen = $_POST['nama_dosen'];
    $prodi = $_POST['prodi'];

    $db->query("
    UPDATE dosen
    SET
        nama_dosen='$nama_dosen',
        prodi='$prodi'
    WHERE nidn='$nidn'
    ");

    header("Location: ../pages/dosen.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Edit Dosen</h2>

<form method="post">

<p>NIDN</p>
<input type="text"
       value="<?= $data['nidn']; ?>"
       readonly>

<p>Nama Dosen</p>
<input type="text"
       name="nama_dosen"
       value="<?= $data['nama_dosen']; ?>">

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