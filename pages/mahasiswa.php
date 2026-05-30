<?php

require '../config/database.php';

$db = getDB();

$data = $db->query("
SELECT *
FROM mahasiswa
ORDER BY nim
");

include '../includes/header.php';
?>

<h2>Data Mahasiswa</h2>

<p>
    <a href="../actions/tambah_mahasiswa.php">
        <button>Tambah Mahasiswa</button>
    </a>
</p>

<table>

<tr>
    <th>NIM</th>
    <th>Nama Mahasiswa</th>
    <th>Prodi</th>
    <th>Angkatan</th>
    <th>Jenis Kelamin</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['nama_mahasiswa']; ?></td>
    <td><?= $row['prodi']; ?></td>
    <td><?= $row['angkatan']; ?></td>
    <td><?= $row['jenis_kelamin']; ?></td>

    <td>
        <a href="../actions/edit_mahasiswa.php?nim=<?= $row['nim']; ?>">
            Edit
        </a>

        |

        <a href="../actions/hapus_mahasiswa.php?nim=<?= $row['nim']; ?>"
           onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>