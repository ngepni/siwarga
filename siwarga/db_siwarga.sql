-- phpMyAdmin SQL Dump
-- Version 5.2.0
-- Database: `db_siwarga`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

-- --------------------------------------------------------

--
-- 1. Struktur tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('warga','admin') DEFAULT 'warga',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
);

--
-- Dumping data untuk `users` (Password: admin123 / andi123)
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Super Admin', 'admin@siwarga.com', 'admin123', 'admin'),
(2, 'Andi Warga', 'andi@warga.com', 'andi123', 'warga'),
(3, 'Budi Santoso', 'budi@warga.com', 'budi123', 'warga');

-- --------------------------------------------------------

--
-- 2. Struktur tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `judul_laporan` varchar(150) NOT NULL,
  `isi_laporan` text NOT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diproses','selesai') DEFAULT 'menunggu',
  `tanggal_lapor` date DEFAULT current_date(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_laporan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

--
-- Dumping data `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `judul_laporan`, `isi_laporan`, `foto_bukti`, `status`, `tanggal_lapor`) VALUES
(1, 2, 'Lampu Jalan Mati', 'Lampu di jalan mawar nomor 3 mati total, mohon diperbaiki.', 'lampumati.jpg', 'selesai', '2026-01-18'),
(2, 3, 'Selokan Mampet', 'Air meluap karena sampah menumpuk di selokan depan pos ronda.', 'selokan.jpg', 'menunggu', '2026-01-19');

-- --------------------------------------------------------

--
-- 3. Struktur tabel `jadwal_acara`
--

CREATE TABLE `jadwal_acara` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_acara` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tempat` varchar(100) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
);

--
-- Dumping data `jadwal_acara`
--

INSERT INTO `jadwal_acara` (`id`, `nama_acara`, `deskripsi`, `tempat`, `tanggal`) VALUES
(1, 'Kerja Bakti Akbar', 'Membersihkan saluran air menghadapi musim hujan.', 'Lapangan Utama', '2026-01-25 08:00:00'),
(2, 'Rapat Rutin RT', 'Membahas kenaikan iuran keamanan.', 'Balai Warga', '2026-02-01 19:30:00');

-- --------------------------------------------------------

--
-- 4. Struktur tabel `pengajuan_pertemuan`
--

CREATE TABLE `pengajuan_pertemuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `judul_pertemuan` varchar(150) NOT NULL,
  `tanggal_waktu` datetime NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_pertemuan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
);

--
-- Dumping data `pengajuan_pertemuan`
--

INSERT INTO `pengajuan_pertemuan` (`id`, `user_id`, `judul_pertemuan`, `tanggal_waktu`, `keterangan`, `status`, `created_at`) VALUES
(1, 2, 'Izin Renovasi Rumah', '2026-01-22 10:00:00', 'Saya ingin bertemu Pak RT untuk tanda tangan izin lingkungan.', 'menunggu', NOW());

-- --------------------------------------------------------

--
-- 5. Struktur tabel `balasan_laporan`
--

CREATE TABLE `balasan_laporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `laporan_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `isi_balasan` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_balasan_laporan` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE
);

COMMIT;