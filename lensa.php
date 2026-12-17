<?php
require "konfigurasi/koneksi.php";

$query = $pdo->query("SELECT * FROM lensa ORDER BY idlensa ASC");
$datalensa = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lensa</title>
    <link rel="stylesheet" href="aset/style.css">
</head>

<body>
    <div class="container">
        <h1>Data Lensa</h1>
        <p>Daftar lensa yang tersedia untuk disewakan.</p>

        <a href="index.php">Kembali ke Dashboard</a>
        <br><br>
        <a href="tambahlensa.php">Tambah Lensa</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Lensa</th>
                <th>Merek</th>
                <th>Harga Sewa per Hari</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>

            <?php foreach ($datalensa as $lensa) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($lensa['namalensa']); ?></td>
                    <td><?= htmlspecialchars($lensa['merek']); ?></td>
                    <td>Rp<?= number_format($lensa['hargasewa'], 0, ',', '.'); ?></td>
                    <td><?= $lensa['stok']; ?></td>
                    <td>
                        <a class="edit" href="editlensa.php?id=<?= $lensa['idlensa']; ?>">Edit</a>
                        <a class="hapus" href="hapuslensa.php?id=<?= $lensa['idlensa']; ?>"
                           onclick="return confirm('Yakin ingin menghapus lensa ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>