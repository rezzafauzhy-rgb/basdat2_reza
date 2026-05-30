<?php

require '../config/database.php';

$db = getDB();

$nim = $_GET['nim'];

$db->query("
DELETE FROM mahasiswa
WHERE nim='$nim'
");

header("Location: ../pages/mahasiswa.php");
exit;