<?php

require '../config/database.php';

$db = getDB();

$mhs = $db->query("
SELECT COUNT(*) total
FROM mahasiswa
")->fetch_assoc();

$dosen = $db->query("
SELECT COUNT(*) total
FROM dosen
")->fetch_assoc();

$mk = $db->query("
SELECT COUNT(*) total
FROM mata_kuliah
")->fetch_assoc();

$kelas = $db->query("
SELECT COUNT(*) total
FROM kelas
")->fetch_assoc();

$nilai = $db->query("
SELECT COUNT(*) total
FROM nilai
")->fetch_assoc();

$tables = $db->query("SHOW TABLES");

include '../includes/header.php';

?>

<h1>Sistem Informasi Akademik (SIAKAD)</h1>
<h3>Universitas Persatuan Islam</h3>

<hr><br>

<div class="card">
    <h3>Total Mahasiswa</h3>
    <h1><?= $mhs['total']; ?></h1>
</div>

<div class="card">
    <h3>Total Dosen</h3>
    <h1><?= $dosen['total']; ?></h1>
</div>

<div class="card">
    <h3>Total Mata Kuliah</h3>
    <h1><?= $mk['total']; ?></h1>
</div>

<div class="card">
    <h3>Total Kelas</h3>
    <h1><?= $kelas['total']; ?></h1>
</div>

<div class="card">
    <h3>Total Data Nilai</h3>
    <h1><?= $nilai['total']; ?></h1>
</div>

<br>

<div class="card">
    <h3>Informasi Aplikasi</h3>

    <p><b>Nama Aplikasi :</b> Sistem Informasi Akademik</p>
    <p><b>Teknologi :</b> PHP Native, MySQL, HTML, CSS, JavaScript</p>
    <p><b>Mata Kuliah :</b> Informatika</p>
</div>

<hr>

<h2>Daftar Tabel Database</h2>

<table>

<tr>
    <th>No</th>
    <th>Nama Tabel</th>
</tr>

<?php

$no = 1;

while($row = $tables->fetch_array())
{
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row[0]; ?></td>
</tr>

<?php
}
?>

</table>

<?php include '../includes/footer.php'; ?>