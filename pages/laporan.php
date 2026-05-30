<?php

require '../config/database.php';

$db = getDB();

$laporan = $db->query("
SELECT
COUNT(*) total_data,
AVG(nilai_akhir) rata_rata,
MAX(nilai_akhir) nilai_tertinggi,
MIN(nilai_akhir) nilai_terendah
FROM nilai
")->fetch_assoc();

include '../includes/header.php';
?>

<h2>Laporan Nilai</h2>

<table border="1" cellpadding="10" cellspacing="0">

<tr>
    <th>Keterangan</th>
    <th>Hasil</th>
</tr>

<tr>
    <td>Total Data Nilai</td>
    <td><?= $laporan['total_data']; ?></td>
</tr>

<tr>
    <td>Rata-rata Nilai</td>
    <td><?= round($laporan['rata_rata'],2); ?></td>
</tr>

<tr>
    <td>Nilai Tertinggi</td>
    <td><?= $laporan['nilai_tertinggi']; ?></td>
</tr>

<tr>
    <td>Nilai Terendah</td>
    <td><?= $laporan['nilai_terendah']; ?></td>
</tr>

</table>

<?php include '../includes/footer.php'; ?>