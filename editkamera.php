<?php
require "konfigurasi/koneksi.php";

$idkamera = $_GET['id'];

$query = $pdo->prepare("SELECT * FROM kamera WHERE idkamera = ?");
$query->execute([$idkamera]);
$kamera = $query->fetch();

if (isset($_POST['simpan'])) {
    $namakamera = $_POST['namakamera'];
    $merek = $_POST['merek'];
    $tipe = $_POST['tipe'];
    $hargasewa = $_POST['hargasewa'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $query = $pdo->prepare("UPDATE kamera SET namakamera = ?, merek = ?, tipe = ?, hargasewa = ?, stok = ?, deskripsi = ? WHERE idkamera = ?");
    $query->execute([$namakamera, $merek, $tipe, $hargasewa, $stok, $deskripsi, $idkamera]);

    header("Location: kamera.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kamera</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

<div class="container">
    <h1>Edit Kamera</h1>

    <form method="POST">
        <p>Nama Kamera</p>
        <input type="text" name="namakamera" value="<?= $kamera['namakamera']; ?>" required>

        <p>Merek</p>
        <input type="text" name="merek" value="<?= $kamera['merek']; ?>" required>

        <p>Tipe</p>
        <input type="text" name="tipe" value="<?= $kamera['tipe']; ?>" required>

        <p>Harga Sewa</p>
        <input type="number" name="hargasewa" value="<?= $kamera['hargasewa']; ?>" required>

        <p>Stok</p>
        <input type="number" name="stok" value="<?= $kamera['stok']; ?>" required>

        <p>Deskripsi</p>
        <textarea name="deskripsi"><?= $kamera['deskripsi']; ?></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan Perubahan</button>
        <a href="kamera.php">Batal</a>
    </form>
</div>

</body>
</html>
