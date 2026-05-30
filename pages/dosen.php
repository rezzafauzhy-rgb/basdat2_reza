<?php

require '../config/database.php';

$db = getDB();

$data = $db->query("
SELECT *
FROM dosen
ORDER BY nidn
");

include '../includes/header.php';
?>

<h2>Data Dosen</h2>

<p>
    <a href="../actions/tambah_dosen.php">
        <button>Tambah Dosen</button>
    </a>
</p>

<table>

<tr>
    <th>NIDN</th>
    <th>Nama Dosen</th>
    <th>Prodi</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>
    <td><?= $row['nidn']; ?></td>
    <td><?= $row['nama_dosen']; ?></td>
    <td><?= $row['prodi']; ?></td>

    <td>
        <a href="../actions/edit_dosen.php?nidn=<?= $row['nidn']; ?>">
            Edit
        </a>

        |

        <a href="../actions/hapus_dosen.php?nidn=<?= $row['nidn']; ?>"
           onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>
    </td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>