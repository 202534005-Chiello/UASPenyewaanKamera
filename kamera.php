<?php
require "konfigurasi/koneksi.php";

$query = $pdo->query("SELECT * FROM kamera ORDER BY idkamera ASC");
$datakamera = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamera</title>
    <link rel="stylesheet" href="aset/style.css">
</head>

<body>
    <div class="container">
        <h1>Data Kamera</h1>
        <p>Daftar kamera yang bisa disewakan.</p>

        <a href="index.php">Kembali ke Dashboard</a>
        <br><br>
        <a href="tambahkamera.php">Tambah Kamera</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Kamera</th>
                <th>Merek</th>
                <th>Tipe</th>
                <th>Harga Sewa</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>

            <?php foreach ($datakamera as $kamera) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($kamera['namakamera']); ?></td>
                    <td><?= htmlspecialchars($kamera['merek']); ?></td>
                    <td><?= htmlspecialchars($kamera['tipe']); ?></td>
                    <td>Rp<?= number_format($kamera['hargasewa'], 0, ',', '.'); ?></td>
                    <td><?= $kamera['stok']; ?></td>
                    <td>
                        <a class="edit" href="editkamera.php?id=<?= $kamera['idkamera']; ?>">Edit</a>

                        <a class="hapus" href="hapuskamera.php?id=<?= $kamera['idkamera']; ?>"
                        onclick="return confirm('Yakin ingin menghapus kamera ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
