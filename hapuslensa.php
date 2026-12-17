<?php
require __DIR__ . "/konfigurasi/koneksi.php";

$idlensa = $_GET['id'];

$query = $pdo->prepare("DELETE FROM lensa WHERE idlensa = ?");
$query->execute([$idlensa]);

header("Location: lensa.php");
exit;
?>
