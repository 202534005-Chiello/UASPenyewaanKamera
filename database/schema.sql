CREATE DATABASE penyewaankamera;

USE penyewaankamera;

CREATE TABLE pelanggan (
    idpelanggan INT AUTO_INCREMENT PRIMARY KEY,
    namapelanggan VARCHAR(100) NOT NULL,
    nohp VARCHAR(15) NOT NULL,
    alamat TEXT NOT NULL
);

CREATE TABLE kamera (
    idkamera INT AUTO_INCREMENT PRIMARY KEY,
    namakamera VARCHAR(100) NOT NULL,
    merek VARCHAR(50) NOT NULL,
    tipe VARCHAR(50) NOT NULL,
    hargasewa INT NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT
);

CREATE TABLE transaksi (
    idtransaksi INT AUTO_INCREMENT PRIMARY KEY,
    idpelanggan INT NOT NULL,
    tanggalpesan DATE NOT NULL,
    tanggalsewa DATE NOT NULL,
    tanggalkembali DATE NOT NULL,
    totalharga INT NOT NULL,
    status VARCHAR(30) NOT NULL,
    jamsewa TIME NOT NULL,
    jamkembali TIME NOT NULL,
    tanggalaktual DATE NULL,
    jamaktual TIME NULL,
    totaldenda INT NOT NULL DEFAULT 0,
    FOREIGN KEY (idpelanggan) REFERENCES pelanggan(idpelanggan)
);

CREATE TABLE detailtransaksi (
    iddetail INT AUTO_INCREMENT PRIMARY KEY,
    idtransaksi INT NOT NULL,
    idkamera INT NOT NULL,
    jumlah INT NOT NULL,
    hargasewa INT NOT NULL,
    subtotal INT NOT NULL,
    dendaperjam INT NOT NULL DEFAULT 5000,
    FOREIGN KEY (idtransaksi) REFERENCES transaksi(idtransaksi),
    FOREIGN KEY (idkamera) REFERENCES kamera(idkamera)
);

CREATE TABLE lensa (
    idlensa INT AUTO_INCREMENT PRIMARY KEY,
    namalensa VARCHAR(100) NOT NULL,
    merek VARCHAR(50) NOT NULL,
    hargasewa INT NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT
);

CREATE TABLE detaillensa (
    iddetaillensa INT AUTO_INCREMENT PRIMARY KEY,
    idtransaksi INT NOT NULL,
    idlensa INT NOT NULL,
    jumlah INT NOT NULL,
    hargasewa INT NOT NULL,
    subtotal INT NOT NULL,
    dendaperjam INT NOT NULL DEFAULT 5000,
    FOREIGN KEY (idtransaksi) REFERENCES transaksi(idtransaksi),
    FOREIGN KEY (idlensa) REFERENCES lensa(idlensa)
);
