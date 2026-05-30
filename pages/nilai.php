<?php

require '../config/database.php';

$db = getDB();

$query = "
SELECT
    n.id_nilai,
    n.nim,
    m.nama_mahasiswa,
    n.id_kelas,
    n.nilai_akhir
FROM nilai n
JOIN mahasiswa m
ON n.nim = m.nim
ORDER BY n.id_nilai DESC
";

$data = $db->query($query);

include '../includes/header.php';
?>

<h2>Data Nilai</h2>

<p>
    <a href="../actions/tambah_nilai.php">
        <button>Tambah Nilai</button>
    </a>
</p>

<table>

<tr>
    <th>ID Nilai</th>
    <th>NIM</th>
    <th>Nama Mahasiswa</th>
    <th>ID Kelas</th>
    <th>Nilai Akhir</th>
    <th>Grade</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) : ?>

<tr>

<td><?= $row['id_nilai']; ?></td>
<td><?= $row['nim']; ?></td>
<td><?= $row['nama_mahasiswa']; ?></td>
<td><?= $row['id_kelas']; ?></td>
<td><?= $row['nilai_akhir']; ?></td>

<td>
<?php

if($row['nilai_akhir'] >= 85)
{
    echo "A";
}
elseif($row['nilai_akhir'] >= 70)
{
    echo "B";
}
elseif($row['nilai_akhir'] >= 60)
{
    echo "C";
}
elseif($row['nilai_akhir'] >= 50)
{
    echo "D";
}
else
{
    echo "E";
}

?>
</td>

<td>

<a href="../actions/edit_nilai.php?id=<?= $row['id_nilai']; ?>">
Edit
</a>

|

<a href="../actions/hapus_nilai.php?id=<?= $row['id_nilai']; ?>"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>