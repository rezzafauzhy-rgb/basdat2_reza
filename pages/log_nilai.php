<?php

require '../config/database.php';

$db = getDB();

$query = "
SELECT *
FROM log_nilai
ORDER BY id_log DESC
";

$data = $db->query($query);

include '../includes/header.php';
?>

<h2>Log Aktivitas Nilai</h2>

<p>
Data ini berasal dari Trigger MySQL
(AFTER UPDATE, AFTER DELETE, BEFORE INSERT)
</p>

<table>

<tr>
    <th>ID Log</th>
    <th>ID Nilai</th>
    <th>Aksi</th>
    <th>Nilai Lama</th>
    <th>Nilai Baru</th>
    <th>Waktu</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>
    <td><?= $row['id_log']; ?></td>
    <td><?= $row['id_nilai']; ?></td>
    <td><?= $row['aksi']; ?></td>
    <td><?= $row['nilai_lama']; ?></td>
    <td><?= $row['nilai_baru']; ?></td>
    <td><?= $row['waktu']; ?></td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>