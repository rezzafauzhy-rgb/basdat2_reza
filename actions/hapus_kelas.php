<?php

require '../config/database.php';

$db = getDB();

$id = $_GET['id'];

$db->query("
DELETE FROM kelas
WHERE id_kelas='$id'
");

header("Location: ../pages/kelas.php");
exit;