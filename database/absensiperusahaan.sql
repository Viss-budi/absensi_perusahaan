-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Apr 2026 pada 17.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensiperusahaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_masuk` time DEFAULT NULL,
  `status` enum('hadir','alpha','telat') NOT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `device` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `user_id`, `tanggal`, `jam_masuk`, `status`, `ip`, `device`) VALUES
(1, 1, '2026-04-04', '17:41:38', 'hadir', NULL, NULL),
(2, 7, '2026-04-04', '17:47:52', 'hadir', NULL, NULL),
(3, 6, '2026-04-04', '17:52:52', 'hadir', NULL, NULL),
(4, 2, '2026-04-04', '18:04:05', 'hadir', NULL, NULL),
(5, 2, '2026-04-05', '08:16:55', 'hadir', NULL, NULL),
(6, 7, '2026-04-05', '14:11:32', 'hadir', NULL, NULL),
(7, 6, '2026-04-05', '14:18:35', 'hadir', NULL, NULL),
(8, 4, '2026-04-05', '14:29:02', 'hadir', NULL, NULL),
(9, 5, '2026-04-05', '14:36:16', 'hadir', '::1', NULL),
(10, 3, '2026-04-05', '14:57:05', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(11, 8, '2026-04-05', '20:12:35', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(12, 9, '2026-04-05', '20:22:49', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(13, 10, '2026-04-05', '22:18:29', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(14, 7, '2026-04-06', '10:19:11', 'telat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(15, 2, '2026-04-06', '10:20:50', 'telat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(16, 6, '2026-04-06', '10:24:36', 'telat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(17, 11, '2026-04-06', '10:45:46', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(18, 9, '2026-04-06', '11:02:36', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(19, 1, '2026-04-06', '11:07:51', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(20, 4, '2026-04-06', '11:22:14', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(21, 12, '2026-04-06', '12:50:24', 'hadir', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(22, 10, '2026-04-06', '16:20:45', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(23, 3, '2026-04-06', '16:48:31', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36'),
(24, 5, '2026-04-06', '16:50:01', 'telat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `departemen`
--

CREATE TABLE `departemen` (
  `id` int(11) NOT NULL,
  `nama_departemen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `departemen`
--

INSERT INTO `departemen` (`id`, `nama_departemen`) VALUES
(1, 'Operasional'),
(2, 'Pemasaran & Penjualan'),
(3, 'Keuangan'),
(4, 'HRD'),
(5, 'IT');

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisi`
--

CREATE TABLE `divisi` (
  `id` int(11) NOT NULL,
  `departemen_id` int(11) DEFAULT NULL,
  `nama_divisi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `divisi`
--

INSERT INTO `divisi` (`id`, `departemen_id`, `nama_divisi`) VALUES
(1, 1, 'Produksi'),
(2, 1, 'Logistik'),
(3, 1, 'Quality Control'),
(4, 2, 'Branding'),
(5, 2, 'Sales'),
(6, 2, 'Customer Relations'),
(7, 3, 'Akuntansi'),
(8, 3, 'Treasury'),
(9, 3, 'Legal'),
(10, 4, 'Rekrutmen'),
(11, 4, 'Payroll'),
(12, 4, 'Training'),
(13, 5, 'Infrastruktur'),
(14, 5, 'Software Development'),
(15, 5, 'Cyber Security');

-- --------------------------------------------------------

--
-- Struktur dari tabel `token`
--

CREATE TABLE `token` (
  `id` int(11) NOT NULL,
  `kode` varchar(10) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `expired` time DEFAULT NULL,
  `divisi_id` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `token`
--

INSERT INTO `token` (`id`, `kode`, `tanggal`, `expired`, `divisi_id`, `status`) VALUES
(4, '406913', '2026-04-04', '07:00:00', NULL, 'aktif'),
(10, '994897', '2026-04-05', '23:00:00', NULL, 'aktif'),
(17, '389086', '2026-04-06', '16:55:00', NULL, 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','karyawan') DEFAULT NULL,
  `departemen_id` int(11) DEFAULT NULL,
  `divisi_id` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `departemen_id`, `divisi_id`, `status`) VALUES
(1, 'Admin Utama', 'admin@gmail.com', '123', 'admin', 5, 14, 'aktif'),
(2, 'Budi Yanto', 'budi@gmail.com', '123', 'karyawan', 3, 7, 'aktif'),
(3, 'Siti Aminah', 'siti@gmail.com', '123', 'karyawan', 1, 3, 'aktif'),
(4, 'Andi Wijaya', 'andi@gmail.com', '123', 'karyawan', 1, 3, 'aktif'),
(5, 'Rina Lestari', 'rina@gmail.com', '123', 'karyawan', 3, 8, 'aktif'),
(6, 'Suci Mahalini', 'suci@gmail.com', '123', 'karyawan', 5, 13, 'aktif'),
(7, 'Molyono ', 'mulyono@gmail.com', '123', 'karyawan', 2, 5, 'aktif'),
(8, 'Rian', 'rian@gmail.com', '123', 'karyawan', 1, 3, 'aktif'),
(9, 'Adel', 'adel@gmail.com', '123', 'karyawan', 2, 4, 'aktif'),
(10, 'sisil', 'sisil@gmail.com', '123', 'karyawan', 2, 6, 'aktif'),
(11, 'Abdul', 'abdul@gmail.com', '123', 'karyawan', 1, 2, 'aktif'),
(12, 'Dani', 'dani@gmail.com', '123', 'karyawan', 4, 12, 'aktif'),
(13, 'Farid', 'farid@gmail.com', '123', 'karyawan', 4, 10, 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `departemen`
--
ALTER TABLE `departemen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departemen_id` (`departemen_id`);

--
-- Indeks untuk tabel `token`
--
ALTER TABLE `token`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_departemen` (`departemen_id`),
  ADD KEY `fk_divisi` (`divisi_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `departemen`
--
ALTER TABLE `departemen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `token`
--
ALTER TABLE `token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `divisi`
--
ALTER TABLE `divisi`
  ADD CONSTRAINT `divisi_ibfk_1` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_departemen` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`),
  ADD CONSTRAINT `fk_divisi` FOREIGN KEY (`divisi_id`) REFERENCES `divisi` (`id`),
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`departemen_id`) REFERENCES `departemen` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`divisi_id`) REFERENCES `divisi` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
