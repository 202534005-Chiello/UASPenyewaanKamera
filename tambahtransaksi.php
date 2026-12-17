
<?php
require "konfigurasi/koneksi.php";

if (isset($_POST['simpan'])) {
    $idpelanggan = $_POST['idpelanggan'];
    $tanggalsewa = $_POST['tanggalsewa'];
    $jamsewa = $_POST['jamsewa'];
    $tanggalkembali = $_POST['tanggalkembali'];
    $jamkembali = $_POST['jamkembali'];

    $jumlahkamera = $_POST['jumlahkamera'] ?? [];
    $jumlahlensa = $_POST['jumlahlensa'] ?? [];

    $mulai = new DateTime("$tanggalsewa $jamsewa");
    $selesai = new DateTime("$tanggalkembali $jamkembali");

    if ($selesai <= $mulai) {
        die("Jadwal pengembalian tidak valid.");
    }

    $durasi = $mulai->diff($selesai)->days;
    if ($mulai->diff($selesai)->h > 0 || $mulai->diff($selesai)->i > 0) {
        $durasi++;
    }
    $durasi = max(1, $durasi);

    $totalharga = 0;
    $datakamera = [];
    $datalensa = [];

    foreach ($jumlahkamera as $id => $jumlah) {
        if ($jumlah > 0) {
            $query = $pdo->prepare("SELECT * FROM kamera WHERE idkamera = ?");
            $query->execute([$id]);
            $data = $query->fetch();

            if (!$data || $jumlah > $data['stok']) {
                die("Stok kamera tidak mencukupi.");
            }

            $data['jumlah'] = $jumlah;
            $datakamera[] = $data;
            $totalharga += $data['hargasewa'] * $jumlah * $durasi;
        }
    }

    foreach ($jumlahlensa as $id => $jumlah) {
        if ($jumlah > 0) {
            $query = $pdo->prepare("SELECT * FROM lensa WHERE idlensa = ?");
            $query->execute([$id]);
            $data = $query->fetch();

            if (!$data || $jumlah > $data['stok']) {
                die("Stok lensa tidak mencukupi.");
            }

            $data['jumlah'] = $jumlah;
            $datalensa[] = $data;
            $totalharga += $data['hargasewa'] * $jumlah * $durasi;
        }
    }

    $query = $pdo->prepare("INSERT INTO transaksi
        (idpelanggan, tanggalpesan, tanggalsewa, jamsewa, tanggalkembali, jamkembali, totalharga, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $query->execute([
        $idpelanggan, date('Y-m-d'), $tanggalsewa, $jamsewa,
        $tanggalkembali, $jamkembali, $totalharga, "Menunggu"
    ]);

    $idtransaksi = $pdo->lastInsertId();

    foreach ($datakamera as $data) {
        $subtotal = $data['hargasewa'] * $data['jumlah'] * $durasi;

        $query = $pdo->prepare("INSERT INTO detailtransaksi
            (idtransaksi, idkamera, jumlah, hargasewa, subtotal, dendaperjam)
            VALUES (?, ?, ?, ?, ?, ?)");

        $query->execute([
            $idtransaksi, $data['idkamera'], $data['jumlah'],
            $data['hargasewa'], $subtotal, 5000
        ]);

        $query = $pdo->prepare("UPDATE kamera SET stok = stok - ? WHERE idkamera = ?");
        $query->execute([$data['jumlah'], $data['idkamera']]);
    }

    foreach ($datalensa as $data) {
        $subtotal = $data['hargasewa'] * $data['jumlah'] * $durasi;

        $query = $pdo->prepare("INSERT INTO detaillensa
            (idtransaksi, idlensa, jumlah, hargasewa, subtotal, dendaperjam)
            VALUES (?, ?, ?, ?, ?, ?)");

        $query->execute([
            $idtransaksi, $data['idlensa'], $data['jumlah'],
            $data['hargasewa'], $subtotal, 5000
        ]);

        $query = $pdo->prepare("UPDATE lensa SET stok = stok - ? WHERE idlensa = ?");
        $query->execute([$data['jumlah'], $data['idlensa']]);
    }

    echo "Transaksi berhasil disimpan.<br>";
    echo "Nomor Transaksi: $idtransaksi<br>";
    echo "Durasi Penyewaan: $durasi hari<br>";
    echo "Total Harga: Rp" . number_format($totalharga, 0, ',', '.');
}

$datapelanggan = $pdo->query("SELECT * FROM pelanggan")->fetchAll();
$daftarkamera = $pdo->query("SELECT * FROM kamera")->fetchAll();
$daftarlensa = $pdo->query("SELECT * FROM lensa")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>
<div class="container">
    <h1>Tambah Transaksi</h1>
    <p>Masukkan informasi penyewaan kamera dan lensa.</p>

    <form method="POST">
        <h2>Informasi Pelanggan</h2>
        <p>Nama Pelanggan</p>
        <select name="idpelanggan" required>
            <option value="">Pilih Pelanggan</option>
            <?php foreach ($datapelanggan as $pelanggan) { ?>
                <option value="<?= $pelanggan['idpelanggan']; ?>">
                    <?= htmlspecialchars($pelanggan['namapelanggan']); ?>
                </option>
            <?php } ?>
        </select>

        <h2>Jadwal Penyewaan</h2>
        <p>Tanggal Sewa</p>
        <input type="date" name="tanggalsewa" required>

        <p>Jam Sewa</p>
        <input type="time" name="jamsewa" required>

        <p>Tanggal Kembali</p>
        <input type="date" name="tanggalkembali" required>

        <p>Jam Kembali</p>
        <input type="time" name="jamkembali" required>

        <h2>Pilih Kamera</h2>
        <table>
            <tr>
                <th>Nama Kamera</th>
                <th>Merek</th>
                <th>Harga Sewa</th>
                <th>Stok</th>
                <th>Jumlah</th>
            </tr>
            <?php foreach ($daftarkamera as $kamera) { ?>
                <tr>
                    <td><?= htmlspecialchars($kamera['namakamera']); ?></td>
                    <td><?= htmlspecialchars($kamera['merek']); ?></td>
                    <td>Rp<?= number_format($kamera['hargasewa'], 0, ',', '.'); ?></td>
                    <td><?= $kamera['stok']; ?></td>
                    <td>
                        <input type="number" name="jumlahkamera[<?= $kamera['idkamera']; ?>]"
                            min="0" max="<?= $kamera['stok']; ?>" value="0">
                    </td>
                </tr>
            <?php } ?>
        </table>

        <h2>Pilih Lensa</h2>
        <table>
            <tr>
                <th>Nama Lensa</th>
                <th>Merek</th>
                <th>Harga Sewa</th>
                <th>Stok</th>
                <th>Jumlah</th>
            </tr>
            <?php foreach ($daftarlensa as $lensa) { ?>
                <tr>
                    <td><?= htmlspecialchars($lensa['namalensa']); ?></td>
                    <td><?= htmlspecialchars($lensa['merek']); ?></td>
                    <td>Rp<?= number_format($lensa['hargasewa'], 0, ',', '.'); ?></td>
                    <td><?= $lensa['stok']; ?></td>
                    <td>
                        <input type="number" name="jumlahlensa[<?= $lensa['idlensa']; ?>]"
                            min="0" max="<?= $lensa['stok']; ?>" value="0">
                    </td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <button type="submit" name="simpan">Simpan Transaksi</button>
        <a href="transaksi.php">Batal</a>
    </form>
</div>
</body>
</html>
