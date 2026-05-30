<?php

require '../config/database.php';

$db = getDB();

$id = $_GET['id'];

$data = $db->query("
SELECT *
FROM kelas
WHERE id_kelas='$id'
")->fetch_assoc();

if(isset($_POST['update']))
{
    $kode_mk = $_POST['kode_mk'];
    $nidn = $_POST['nidn'];
    $semester = $_POST['semester'];

    $db->query("
    UPDATE kelas
    SET
        kode_mk='$kode_mk',
        nidn='$nidn',
        semester='$semester'
    WHERE id_kelas='$id'
    ");

    header("Location: ../pages/kelas.php");
    exit;
}

include '../includes/header.php';
?>

<h2>Edit Kelas</h2>

<form method="post">

<p>Kode Mata Kuliah</p>
<input type="text"
       name="kode_mk"
       value="<?= $data['kode_mk']; ?>">

<p>NIDN</p>
<input type="text"
       name="nidn"
       value="<?= $data['nidn']; ?>">

<p>Semester</p>
<input type="number"
       name="semester"
       value="<?= $data['semester']; ?>">

<br><br>

<button type="submit" name="update">
    Update
</button>

</form>

<?php include '../includes/footer.php'; ?>