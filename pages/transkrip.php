<?php

require '../config/database.php';

$db = getDB();

$query = "
SELECT
    m.nim,
    m.nama_mahasiswa,
    mk.nama_mk,
    mk.sks,
    n.nilai_akhir,
    fn_grade(n.nilai_akhir) AS grade,
    k.semester

FROM nilai n

INNER JOIN mahasiswa m
    ON n.nim = m.nim

INNER JOIN kelas k
    ON n.id_kelas = k.id_kelas

INNER JOIN mata_kuliah mk
    ON k.kode_mk = mk.kode_mk

ORDER BY m.nim ASC
";

$data = $db->query($query);

include '../includes/header.php';
?>

<h2>Transkrip Nilai Mahasiswa</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

<tr>
    <th>NIM</th>
    <th>Nama Mahasiswa</th>
    <th>Mata Kuliah</th>
    <th>SKS</th>
    <th>Nilai Akhir</th>
    <th>Grade</th>
    <th>Semester</th>
</tr>

<?php if($data && $data->num_rows > 0): ?>

    <?php while($row = $data->fetch_assoc()): ?>

    <tr>
        <td><?= $row['nim']; ?></td>
        <td><?= $row['nama_mahasiswa']; ?></td>
        <td><?= $row['nama_mk']; ?></td>
        <td><?= $row['sks']; ?></td>
        <td><?= $row['nilai_akhir']; ?></td>
        <td><?= $row['grade']; ?></td>
        <td><?= $row['semester']; ?></td>
    </tr>

    <?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="7">Data transkrip belum tersedia</td>
</tr>

<?php endif; ?>

</table>

<?php include '../includes/footer.php'; ?>