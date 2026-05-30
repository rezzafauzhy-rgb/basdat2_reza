<?php

require '../config/database.php';

$db = getDB();

$id = $_GET['id'];

$db->query("
DELETE FROM nilai
WHERE id_nilai='$id'
");

header("Location: ../pages/nilai.php");
exit;