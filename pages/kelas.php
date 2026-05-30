<?php

require '../config/database.php';

$db = getDB();

$query = "
SELECT
    k.id_kelas,
    k.kode_mk,
    mk.nama_mk,
    k.nidn,
    d.nama_dosen,
    k.semester
FROM kelas k
JOIN mata_kuliah mk ON k.kode_mk = mk.kode_mk
JOIN dosen d ON k.nidn = d.nidn
ORDER BY k.id_kelas
";

$data = $db->query($query);

include '../includes/header.php';
?>

<h2>Data Kelas</h2>

<p>
    <a href="../actions/tambah_kelas.php">
        <button>Tambah Kelas</button>
    </a>
</p>

<table>

<tr>
    <th>ID Kelas</th>
    <th>Kode MK</th>
    <th>Nama Mata Kuliah</th>
    <th>NIDN</th>
    <th>Nama Dosen</th>
    <th>Semester</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>
    <td><?= $row['id_kelas']; ?></td>
    <td><?= $row['kode_mk']; ?></td>
    <td><?= $row['nama_mk']; ?></td>
    <td><?= $row['nidn']; ?></td>
    <td><?= $row['nama_dosen']; ?></td>
    <td><?= $row['semester']; ?></td>

    <td>
        <a href="../actions/edit_kelas.php?id=<?= $row['id_kelas']; ?>">
            Edit
        </a>

        |

        <a href="../actions/hapus_kelas.php?id=<?= $row['id_kelas']; ?>"
           onclick="return confirm('Yakin hapus data?')">
            Hapus
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>