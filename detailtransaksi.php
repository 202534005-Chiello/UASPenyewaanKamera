<?php
require "konfigurasi/koneksi.php";

$idtransaksi = $_GET['id'] ?? 0;

$query = $pdo->prepare("
    SELECT transaksi.*, pelanggan.namapelanggan
    FROM transaksi
    JOIN pelanggan ON transaksi.idpelanggan = pelanggan.idpelanggan
    WHERE idtransaksi = ?
");
$query->execute([$idtransaksi]);
$transaksi = $query->fetch();

if (!$transaksi) {
    die("Data transaksi tidak ditemukan.");
}

$query = $pdo->prepare("
    SELECT detailtransaksi.*, kamera.namakamera
    FROM detailtransaksi
    JOIN kamera ON detailtransaksi.idkamera = kamera.idkamera
    WHERE idtransaksi = ?
");
$query->execute([$idtransaksi]);
$datakamera = $query->fetchAll();

$query = $pdo->prepare("
    SELECT detaillensa.*, lensa.namalensa
    FROM detaillensa
    JOIN lensa ON detaillensa.idlensa = lensa.idlensa
    WHERE idtransaksi = ?
");
$query->execute([$idtransaksi]);
$datalensa = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>
<div class="container">

    <h1>Detail Transaksi</h1>

    <p>Nomor Transaksi: <?= $transaksi['idtransaksi']; ?></p>
    <p>Nama Pelanggan: <?= htmlspecialchars($transaksi['namapelanggan']); ?></p>
    <p>Tanggal Sewa: <?= $transaksi['tanggalsewa']; ?></p>
    <p>Jam Sewa: <?= $transaksi['jamsewa']; ?></p>
    <p>Tanggal Kembali: <?= $transaksi['tanggalkembali']; ?></p>
    <p>Jam Kembali: <?= $transaksi['jamkembali']; ?></p>

    <h2>Daftar Kamera</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Kamera</th>
            <th>Jumlah</th>
            <th>Harga Sewa</th>
            <th>Subtotal</th>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($datakamera as $kamera) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($kamera['namakamera']); ?></td>
            <td><?= $kamera['jumlah']; ?></td>
            <td>Rp<?= number_format($kamera['hargasewa'], 0, ',', '.'); ?></td>
            <td>Rp<?= number_format($kamera['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Daftar Lensa</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Lensa</th>
            <th>Jumlah</th>
            <th>Harga Sewa</th>
            <th>Subtotal</th>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($datalensa as $lensa) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($lensa['namalensa']); ?></td>
            <td><?= $lensa['jumlah']; ?></td>
            <td>Rp<?= number_format($lensa['hargasewa'], 0, ',', '.'); ?></td>
            <td>Rp<?= number_format($lensa['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Total Harga</h2>
    <p>Rp<?= number_format($transaksi['totalharga'], 0, ',', '.'); ?></p>

    <h2>Informasi Pengembalian</h2>
    <p>Tanggal Aktual: <?= $transaksi['tanggalaktual'] ?? '-'; ?></p>
    <p>Jam Aktual: <?= $transaksi['jamaktual'] ?? '-'; ?></p>
    <p>Total Denda: Rp<?= number_format($transaksi['totaldenda'], 0, ',', '.'); ?></p>
    <p>Status: <?= htmlspecialchars($transaksi['status']); ?></p>

    <?php if ($transaksi['tanggalaktual'] == NULL) { ?>
        <h2>Pengembalian Barang</h2>

        <form action="prosespengembalian.php" method="POST">
            <input type="hidden" name="idtransaksi" value="<?= $transaksi['idtransaksi']; ?>">

            <p>Tanggal Pengembalian Aktual</p>
            <input type="date" name="tanggalaktual" required>

            <p>Jam Pengembalian Aktual</p>
            <input type="time" name="jamaktual" required>

            <br><br>
            <button type="submit" name="kembali">Simpan Pengembalian</button>
        </form>
    <?php } else { ?>
        <p>Barang sudah dikembalikan.</p>
    <?php } ?>

    <br>
    <a href="transaksi.php">Kembali ke Data Transaksi</a>

</div>
</body>
</html>
