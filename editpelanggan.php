<?php
require "konfigurasi/koneksi.php";

$idpelanggan = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM pelanggan WHERE idpelanggan = ?");
$query->execute([$idpelanggan]);
$pelanggan = $query->fetch();

if (isset($_POST['simpan'])) {
    $namapelanggan = $_POST['namapelanggan'];
    $nohp = $_POST['nohp'];
    $alamat = $_POST['alamat'];
    $query = $pdo->prepare("UPDATE pelanggan SET namapelanggan = ?, nohp = ?, alamat = ? WHERE idpelanggan = ?");
    $query->execute([$namapelanggan, $nohp, $alamat, $idpelanggan]);
    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

<div class="container">
    <h1>Edit Pelanggan</h1>

    <form method="POST">
        <p>Nama Pelanggan</p>
        <input type="text" name="namapelanggan" value="<?= $pelanggan['namapelanggan']; ?>" required>

        <p>Nomor HP</p>
        <input type="text" name="nohp" value="<?= $pelanggan['nohp']; ?>" required>

        <p>Alamat</p>
        <textarea name="alamat" required><?= $pelanggan['alamat']; ?></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan Perubahan</button>
        <a href="pelanggan.php">Batal</a>
    </form>
</div>

</body>
</html>