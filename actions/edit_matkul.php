<?php

require '../config/database.php';

$db = getDB();

$kode_mk = $_GET['kode_mk'];

$data = $db->query("
SELECT *
FROM mata_kuliah
WHERE kode_mk='$kode_mk'
")->fetch_assoc();

if(isset($_POST['update']))
{
    $nama_mk = $_POST['nama_mk'];
    $sks = $_POST['sks'];

    $db->query("
    UPDATE mata_kuliah
    SET
        nama_mk='$nama_mk',
        sks='$sks'
    WHERE kode_mk='$kode_mk'
    ");

    header("Location: ../pages/matkul.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Edit Mata Kuliah</h2>

<form method="post">

<p>Kode Mata Kuliah</p>
<input type="text"
       value="<?= $data['kode_mk']; ?>"
       readonly>

<p>Nama Mata Kuliah</p>
<input type="text"
       name="nama_mk"
       value="<?= $data['nama_mk']; ?>">

<p>SKS</p>
<input type="number"
       name="sks"
       value="<?= $data['sks']; ?>">

<br><br>

<button type="submit" name="update">
    Update
</button>

</form>

<?php include '../includes/footer.php'; ?>