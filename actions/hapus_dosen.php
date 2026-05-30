<?php

require '../config/database.php';

$db = getDB();

$nidn = $_GET['nidn'];

$db->query("
DELETE FROM dosen
WHERE nidn='$nidn'
");

header("Location: ../pages/dosen.php");
exit;