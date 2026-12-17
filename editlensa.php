<?php
require "konfigurasi/koneksi.php";

$idlensa = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM lensa WHERE idlensa = ?");
$query->execute([$idlensa]);
$lensa = $query->fetch();

if (isset($_POST['simpan'])) {
    $namalensa = $_POST['namalensa'];
    $merek = $_POST['merek'];
    $hargasewa = $_POST['hargasewa'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $query = $pdo->prepare("UPDATE lensa SET namalensa = ?, merek = ?, hargasewa = ?, stok = ?, deskripsi = ? WHERE idlensa = ?");
    $query->execute([$namalensa, $merek, $hargasewa, $stok, $deskripsi, $idlensa]);
    header("Location: lensa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Lensa</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

<div class="container">
    <h1>Edit Lensa</h1>

    <form method="POST">
        <p>Nama Lensa</p>
        <input type="text" name="namalensa" value="<?= $lensa['namalensa']; ?>" required>

        <p>Merek</p>
        <input type="text" name="merek" value="<?= $lensa['merek']; ?>" required>

        <p>Harga Sewa</p>
        <input type="number" name="hargasewa" value="<?= $lensa['hargasewa']; ?>" required>

        <p>Stok</p>
        <input type="number" name="stok" value="<?= $lensa['stok']; ?>" required>

        <p>Deskripsi</p>
        <textarea name="deskripsi"><?= $lensa['deskripsi']; ?></textarea>

        <br><br>
        <button type="submit" name="simpan">Simpan Perubahan</button>
        <a href="lensa.php">Batal</a>
    </form>
</div>

</body>
</html>
