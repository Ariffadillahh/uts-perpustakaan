-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 10, 2025 at 03:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arif_fadillah_2407411007`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `alamat`, `no_telp`) VALUES
(4, 'Arif', 'Jl Jauh', '081293772795'),
(5, 'Iqbal', 'Jl Bunggur', '082278348343'),
(6, 'Reza', 'Jl Condet', '084345342443'),
(7, 'Raka', 'Jl Bogor', '0843847232'),
(8, 'Tyo', 'Jl Bogor', '085784934332'),
(9, 'Darwin', 'Jl Cilangkap', '0843877492'),
(10, 'Adien', 'Jl Priuk', '08328478222'),
(11, 'Amos', 'Jl Fifa', '083848373534'),
(12, 'Radit', 'Jl Depoj', '0823827324'),
(13, 'Bowo', 'Jl Citayem', '088347837232');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `kategori`, `cover`, `stok`) VALUES
(13, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', '2005', 'Novel', '68e9001e62f03-OIP (9).jpeg', 11),
(14, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', '1980', 'Sejarah', '68e9000877516-OIP (8).jpeg', 7),
(15, 'Filosofi Teras', 'Henry Manampiring', 'Kompas Gramedia', '2018', 'Motivasi', '68e8fff25ba71-OIP (7).jpeg', 15),
(16, 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', '2009', 'Novel', '68e8ffd06f63d-OIP (6).jpeg', 10),
(17, 'Dilan 1990', 'Pidi Baiq', 'Pastel Books', '2014', 'Romance', '68e8ffb49151a-OIP (5).jpeg', 20),
(18, 'The Power of Habit', 'Charles Duhigg', 'Random House', '2012', 'Psikologi', '68e8ff9b226a7-OIP (4).jpeg', 9),
(19, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'Plata Publishing', '1997', 'Bisnis', '68e8ff7b5a233-OIP (3).jpeg', 12),
(20, 'Atomic Habits', 'James Clear', 'Avery', '2018', 'Self Improvement', '68e8fef4c127f-OIP (2).jpeg', 17),
(21, 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', '2002', 'Novel', '68e8fed588e43-OIP (1).jpeg', 4),
(22, 'Sapiens', 'Yuval Noah Harari', 'Harper', '2014', 'Sejarah', '68e8fea673bfe-OIP.jpeg', 11);

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_anggota` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_buku`, `id_anggota`, `tanggal_pinjam`, `tanggal_kembali`, `status`) VALUES
(6, 21, 6, '2025-10-10', NULL, 'Dipinjam'),
(7, 19, 5, '2025-10-10', '2025-10-10', 'Dikembalikan'),
(8, 19, 4, '2025-10-10', '2025-10-10', 'Dikembalikan'),
(9, 19, 12, '2025-10-10', NULL, 'Dipinjam'),
(10, 21, 6, '2025-10-10', NULL, 'Dipinjam'),
(11, 14, 10, '2025-10-10', NULL, 'Dipinjam'),
(12, 13, 7, '2025-10-10', NULL, 'Dipinjam'),
(13, 21, 11, '2025-10-10', NULL, 'Dipinjam'),
(14, 20, 4, '2025-10-10', NULL, 'Dipinjam'),
(15, 22, 9, '2025-10-01', '2025-10-10', 'Dikembalikan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
