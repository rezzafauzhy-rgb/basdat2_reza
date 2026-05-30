<?php

require '../config/database.php';

$db = getDB();

$id = $_GET['id'];

$data = $db->query("
SELECT *
FROM nilai
WHERE id_nilai='$id'
")->fetch_assoc();

if(isset($_POST['update']))
{

    $nilai = $_POST['nilai_akhir'];

    $db->query("
    UPDATE nilai
    SET nilai_akhir='$nilai'
    WHERE id_nilai='$id'
    ");

    header("Location: ../pages/nilai.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Edit Nilai</h2>

<form method="post">

<p>NIM</p>
<input type="text"
value="<?= $data['nim']; ?>"
readonly>

<p>ID Kelas</p>
<input type="text"
value="<?= $data['id_kelas']; ?>"
readonly>

<p>Nilai Akhir</p>
<input type="number"
name="nilai_akhir"
value="<?= $data['nilai_akhir']; ?>">

<br><br>

<button type="submit" name="update">
Update
</button>

</form>

<?php include '../includes/footer.php'; ?>