<?php

require '../config/database.php';

$db = getDB();

$data = $db->query("
SELECT *
FROM mata_kuliah
ORDER BY kode_mk
");

include '../includes/header.php';
?>

<h2>Data Mata Kuliah</h2>

<p>
    <a href="../actions/tambah_matkul.php">
        <button>Tambah Mata Kuliah</button>
    </a>
</p>

<table>

<tr>
    <th>Kode MK</th>
    <th>Nama Mata Kuliah</th>
    <th>SKS</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>
    <td><?= $row['kode_mk']; ?></td>
    <td><?= $row['nama_mk']; ?></td>
    <td><?= $row['sks']; ?></td>

    <td>
        <a href="../actions/edit_matkul.php?kode_mk=<?= $row['kode_mk']; ?>">
            Edit
        </a>

        |

        <a href="../actions/hapus_matkul.php?kode_mk=<?= $row['kode_mk']; ?>"
           onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>
    </td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>