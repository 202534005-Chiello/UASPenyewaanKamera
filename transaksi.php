<?php
require "konfigurasi/koneksi.php";

$query = $pdo->query("
    SELECT transaksi.*, pelanggan.namapelanggan
    FROM transaksi
    JOIN pelanggan ON transaksi.idpelanggan = pelanggan.idpelanggan
    ORDER BY transaksi.idtransaksi ASC
");

$datatransaksi = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="aset/style.css">
</head>

<body>
    <div class="container">
        <h1>Data Transaksi</h1>
        <p>Daftar seluruh transaksi penyewaan kamera.</p>

        <a href="index.php">Kembali ke Dashboard</a>
        <br><br>
        <a href="tambahtransaksi.php">Tambah Transaksi</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Pesan</th>
                <th>Tanggal Sewa</th>
                <th>Jam Sewa</th>
                <th>Tanggal Kembali</th>
                <th>Jam Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($datatransaksi as $transaksi) { ?>
                <tr>
                    <td><?= $transaksi['idtransaksi']; ?></td>
                    <td><?= htmlspecialchars($transaksi['namapelanggan']); ?></td>
                    <td><?= $transaksi['tanggalpesan']; ?></td>
                    <td><?= $transaksi['tanggalsewa']; ?></td>
                    <td><?= $transaksi['jamsewa']; ?></td>
                    <td><?= $transaksi['tanggalkembali']; ?></td>
                    <td><?= $transaksi['jamkembali']; ?></td>
                    <td>Rp<?= number_format($transaksi['totalharga'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($transaksi['status']); ?></td>
                    <td>
                        <a href="detailtransaksi.php?id=<?= $transaksi['idtransaksi']; ?>">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
