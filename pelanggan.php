<?php
require "konfigurasi/koneksi.php";

$query = $pdo->query("SELECT * FROM pelanggan ORDER BY idpelanggan ASC");
$datapelanggan = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="aset/style.css">
</head>

<body>
    <div class="container">
        <h1>Data Pelanggan</h1>
        <p>Daftar pelanggan penyewaan kamera.</p>

        <a href="index.php">Kembali ke Dashboard</a>
        <br><br>
        <a href="tambahpelanggan.php">Tambah Pelanggan</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>

            <?php foreach ($datapelanggan as $pelanggan) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($pelanggan['namapelanggan']); ?></td>
                    <td><?= htmlspecialchars($pelanggan['nohp']); ?></td>
                    <td><?= htmlspecialchars($pelanggan['alamat']); ?></td>
                    <td>
                        <a class = "edit" href="editpelanggan.php?id=<?= $pelanggan['idpelanggan']; ?>">Edit</a>
                        <a class = "hapus" href="hapuspelanggan.php?id=<?= $pelanggan['idpelanggan']; ?>"
                           onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
