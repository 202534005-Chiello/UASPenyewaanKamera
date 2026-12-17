<?php
require __DIR__ . "/konfigurasi/koneksi.php";

$idkamera = $_GET['id'];
$query = $pdo->prepare("DELETE FROM kamera WHERE idkamera = ?");
$query->execute([$idkamera]);

header("Location: kamera.php");
exit;
?>
