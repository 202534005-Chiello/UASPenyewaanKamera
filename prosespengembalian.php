<?php
require "konfigurasi/koneksi.php";

if (isset($_POST['kembali'])) {
    $idtransaksi = $_POST['idtransaksi'];
    $tanggalaktual = $_POST['tanggalaktual'];
    $jamaktual = $_POST['jamaktual'];

    // Mengambil data transaksi
    $query = $pdo->prepare("SELECT * FROM transaksi WHERE idtransaksi = ?");
    $query->execute([$idtransaksi]);
    $transaksi = $query->fetch();

    if (!$transaksi) {
        die("Transaksi tidak ditemukan.");
    }

    if ($transaksi['tanggalaktual'] != NULL) {
        die("Transaksi ini sudah dikembalikan.");
    }

    // Menghitung keterlambatan
    $jadwal = new DateTime($transaksi['tanggalkembali'] . " " . $transaksi['jamkembali']);
    $aktual = new DateTime($tanggalaktual . " " . $jamaktual);

    $selisihdetik = $aktual->getTimestamp() - $jadwal->getTimestamp();
    $jamterlambat = 0;

    if ($selisihdetik > 0) {
        $jamterlambat = ceil($selisihdetik / 3600);
    }

    $totaldenda = 0;

    // Mengambil detail kamera
    $query = $pdo->prepare("SELECT * FROM detailtransaksi WHERE idtransaksi = ?");
    $query->execute([$idtransaksi]);
    $datakamera = $query->fetchAll();

    foreach ($datakamera as $kamera) {
        $denda = $kamera['jumlah'] * $jamterlambat * $kamera['dendaperjam'];
        $totaldenda += $denda;

        $query = $pdo->prepare("UPDATE kamera SET stok = stok + ? WHERE idkamera = ?");
        $query->execute([$kamera['jumlah'], $kamera['idkamera']]);
    }

    // Mengambil detail lensa
    $query = $pdo->prepare("SELECT * FROM detaillensa WHERE idtransaksi = ?");
    $query->execute([$idtransaksi]);
    $datalensa = $query->fetchAll();

    foreach ($datalensa as $lensa) {
        $denda = $lensa['jumlah'] * $jamterlambat * $lensa['dendaperjam'];
        $totaldenda += $denda;

        $query = $pdo->prepare("UPDATE lensa SET stok = stok + ? WHERE idlensa = ?");
        $query->execute([$lensa['jumlah'], $lensa['idlensa']]);
    }

    // Menyimpan data pengembalian
    $query = $pdo->prepare("
        UPDATE transaksi
        SET tanggalaktual = ?, jamaktual = ?, totaldenda = ?, status = ?
        WHERE idtransaksi = ?
    ");

    $query->execute([
        $tanggalaktual,
        $jamaktual,
        $totaldenda,
        "Selesai",
        $idtransaksi
    ]);

    echo "Pengembalian berhasil diproses.<br>";
    echo "Keterlambatan: " . $jamterlambat . " jam<br>";
    echo "Total Denda: Rp" . number_format($totaldenda, 0, ',', '.');
    echo "<br><br>";
    echo '<a href="transaksi.php">Kembali ke Data Transaksi</a>';
}
?>
