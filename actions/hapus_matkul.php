<?php

require '../config/database.php';

$db = getDB();

$kode_mk = $_GET['kode_mk'];

$db->query("
DELETE FROM mata_kuliah
WHERE kode_mk='$kode_mk'
");

header("Location: ../pages/matkul.php");
exit;