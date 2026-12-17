<?php
require "konfigurasi/koneksi.php";

if (isset($_POST['simpan'])) {
    $namalensa = $_POST['namalensa'];
    $merek = $_POST['merek'];
    $hargasewa = $_POST['hargasewa'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $query = $pdo->prepare("INSERT INTO lensa VALUES (NULL, ?, ?, ?, ?, ?)");
    $query->execute([$namalensa, $merek, $hargasewa, $stok, $deskripsi]);
    header("Location: lensa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lensa</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

<div class="container">
    <h1>Tambah Lensa</h1>

    <form method="POST">
        <p>Nama Lensa</p>
        <input type="text" name="namalensa" required>

        <p>Merek</p>
        <input type="text" name="merek" required>

        <p>Harga Sewa</p>
        <input type="number" name="hargasewa" required>

        <p>Stok</p>
        <input type="number" name="stok" required>

        <p>Deskripsi</p>
        <textarea name="deskripsi"></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="lensa.php">Batal</a>
    </form>
</div>

</body>
</html>
