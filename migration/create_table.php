<?php
require_once __DIR__ . '/../config/database.php'; 

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

try {
    $sqlBuku = "
    CREATE TABLE IF NOT EXISTS buku (
        id_buku INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(100) NOT NULL,
        penulis VARCHAR(100),
        penerbit VARCHAR(100),
        tahun_terbit VARCHAR(100),
        kategori VARCHAR(50),
        cover VARCHAR(50),
        stok INT(11)
    ) ENGINE=InnoDB;
    ";
    $conn->query($sqlBuku);

    $sqlAnggota = "
    CREATE TABLE IF NOT EXISTS anggota (
        id_anggota INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        alamat VARCHAR(200),
        no_telp VARCHAR(15)
    ) ENGINE=InnoDB;
    ";
    $conn->query($sqlAnggota);

    $sqlPeminjaman = "
    CREATE TABLE IF NOT EXISTS peminjaman (
        id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
        id_buku INT NOT NULL,
        id_anggota INT NOT NULL,
        tanggal_pinjam DATE NOT NULL,
        tanggal_kembali DATE,
        status ENUM('Dipinjam', 'Dikembalikan') DEFAULT 'Dipinjam',
        FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE ON UPDATE CASCADE,
        FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB;
    ";
    $conn->query($sqlPeminjaman);

    echo "✅ Semua tabel berhasil dibuat!";
} catch (Exception $e) {
    echo "❌ Terjadi kesalahan: " . $e->getMessage();
}

$conn->close();
