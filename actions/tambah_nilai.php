<?php

require '../config/database.php';

$db = getDB();

if(isset($_POST['simpan']))
{

    $nim = $_POST['nim'];
    $id_kelas = $_POST['id_kelas'];
    $nilai = $_POST['nilai_akhir'];

    try
    {

        $db->begin_transaction();

        $db->query("
        INSERT INTO nilai
        (
            nim,
            id_kelas,
            nilai_akhir
        )
        VALUES
        (
            '$nim',
            '$id_kelas',
            '$nilai'
        )
        ");

        $db->commit();

        header("Location: ../pages/nilai.php");
        exit;

    }
    catch(Exception $e)
    {

        $db->rollback();

        echo "Gagal Simpan Data";
    }

}

include '../includes/header.php';
?>

<h2>Tambah Nilai</h2>

<form method="post">

<p>NIM</p>
<input type="text" name="nim" required>

<p>ID Kelas</p>
<input type="number" name="id_kelas" required>

<p>Nilai Akhir</p>
<input type="number" name="nilai_akhir" required>

<br><br>

<button type="submit" name="simpan">
Simpan
</button>

</form>

<?php include '../includes/footer.php'; ?>