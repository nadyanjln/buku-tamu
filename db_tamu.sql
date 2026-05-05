-- phpMyAdmin SQL Dump
-- Database: db_tamu
-- Buku Tamu (Guest Book) — schema lengkap dengan dukungan upload foto
-- dan login tamu untuk check-in kehadiran.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

-- Table: admin (untuk login dashboard)
CREATE TABLE IF NOT EXISTS `admin` (
  `users` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `Pembaruhan` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

INSERT INTO `admin` (`users`, `username`, `password`, `Pembaruhan`) VALUES
(1, 'admin', 'admin', '2019-11-11 03:33:36');

-- --------------------------------------------------------

-- Table: tb_tamu (data tamu + kredensial check-in)
-- Kolom `username` & `password` opsional — diisi admin agar tamu
-- bisa login di halaman /logintamu untuk menandai kehadiran.
-- Kolom `kehadiran` otomatis diisi NOW() saat tamu berhasil login.
CREATE TABLE IF NOT EXISTS `tb_tamu` (
  `id_tamu` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `kehadiran` datetime DEFAULT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=latin1;


-- Index & auto-increment
ALTER TABLE `admin`   ADD PRIMARY KEY (`users`);
ALTER TABLE `tb_tamu` ADD PRIMARY KEY (`id_tamu`), ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `admin`   MODIFY `users`   int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `tb_tamu` MODIFY `id_tamu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- --------------------------------------------------------
-- MIGRATION: Jalankan blok ini bila database `db_tamu` sudah ada
-- (mis. dari versi sebelumnya yang belum punya kolom foto / login tamu).
-- Boleh dijalankan ulang dengan aman karena pakai IF NOT EXISTS / IGNORE.
-- --------------------------------------------------------
-- ALTER TABLE `tb_tamu` ADD COLUMN `foto`      VARCHAR(255) NULL DEFAULT NULL AFTER `alamat`;
-- ALTER TABLE `tb_tamu` ADD COLUMN `username`  VARCHAR(50)  NULL DEFAULT NULL AFTER `foto`;
-- ALTER TABLE `tb_tamu` ADD COLUMN `password`  VARCHAR(255) NULL DEFAULT NULL AFTER `username`;
-- ALTER TABLE `tb_tamu` ADD COLUMN `kehadiran` DATETIME     NULL DEFAULT NULL AFTER `password`;
-- ALTER TABLE `tb_tamu` ADD UNIQUE KEY `username` (`username`);
