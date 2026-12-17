<?php
require "konfigurasi/koneksi.php";

if (isset($_POST['simpan'])) {
    $namapelanggan = $_POST['namapelanggan'];
    $nohp = $_POST['nohp'];
    $alamat = $_POST['alamat'];
    $query = $pdo->prepare("INSERT INTO pelanggan VALUES (NULL, ?, ?, ?)");
    $query->execute([$namapelanggan, $nohp, $alamat]);
    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

<div class="container">
    <h1>Tambah Pelanggan</h1>

    <form method="POST">
        <p>Nama Pelanggan</p>
        <input type="text" name="namapelanggan" required>

        <p>Nomor HP</p>
        <input type="text" name="nohp" required>

        <p>Alamat</p>
        <textarea name="alamat" required></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="pelanggan.php">Batal</a>
    </form>
</div>

</body>
</html>
