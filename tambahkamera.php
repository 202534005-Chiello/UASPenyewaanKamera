<?php
require "konfigurasi/koneksi.php";

if (isset($_POST['simpan'])) {
    $namakamera = $_POST['namakamera'];
    $merek = $_POST['merek'];
    $tipe = $_POST['tipe'];
    $hargasewa = $_POST['hargasewa'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $query = $pdo->prepare("INSERT INTO kamera VALUES (NULL, ?, ?, ?, ?, ?, ?)");
    $query->execute([$namakamera, $merek, $tipe, $hargasewa, $stok, $deskripsi]);
    header("Location: kamera.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Kamera</title>
    <link rel="stylesheet" href="aset/style.css">
</head>

<body>
<div class="container">
    <h1>Tambah Kamera</h1>

    <form method="POST">
        <p>Nama Kamera</p>
        <input type="text" name="namakamera" required>

        <p>Merek</p>
        <input type="text" name="merek" required>

        <p>Tipe</p>
        <input type="text" name="tipe" required>

        <p>Harga Sewa</p>
        <input type="number" name="hargasewa" required>

        <p>Stok</p>
        <input type="number" name="stok" required>

        <p>Deskripsi</p>
        <textarea name="deskripsi"></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="kamera.php">Batal</a>
    </form>

</div>
</body>

</html>
