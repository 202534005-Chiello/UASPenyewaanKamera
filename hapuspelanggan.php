<?php
require __DIR__ . "/konfigurasi/koneksi.php";

$idpelanggan = $_GET['id'];
$query = $pdo->prepare("DELETE FROM pelanggan WHERE idpelanggan = ?");
$query->execute([$idpelanggan]);
header("Location: pelanggan.php");
exit;
?>