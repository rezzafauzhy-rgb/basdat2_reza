<?php

require '../config/database.php';

$db = getDB();

if(isset($_POST['simpan']))
{

    $nim = $_POST['nim'];
    $nama_mahasiswa = $_POST['nama_mahasiswa'];
    $prodi = $_POST['prodi'];
    $angkatan = $_POST['angkatan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $db->query("
    INSERT INTO mahasiswa
    (
        nim,
        nama_mahasiswa,
        prodi,
        angkatan,
        jenis_kelamin
    )
    VALUES
    (
        '$nim',
        '$nama_mahasiswa',
        '$prodi',
        '$angkatan',
        '$jenis_kelamin'
    )
    ");

    header('Location: ../pages/mahasiswa.php');
    exit;
}

include '../includes/header.php';
?>

<h2>Tambah Mahasiswa</h2>

<form method="post">

<p>NIM</p>
<input type="text" name="nim" required>

<p>Nama Mahasiswa</p>
<input type="text" name="nama_mahasiswa" required>

<p>Program Studi</p>
<input type="text" name="prodi" required>

<p>Angkatan</p>
<input type="number" name="angkatan" required>

<p>Jenis Kelamin</p>

<select name="jenis_kelamin" required>
    <option value="">-- Pilih --</option>
    <option value="L">Laki-Laki</option>
    <option value="P">Perempuan</option>
</select>

<br><br>

<button type="submit" name="simpan">
    Simpan
</button>

</form>

<?php include '../includes/footer.php'; ?>