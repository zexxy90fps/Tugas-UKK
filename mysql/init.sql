-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Waktu pembuatan: 05 Mar 2026 pada 01.15
-- Versi server: 8.0.45
-- Versi PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_ukk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id` int NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `kode_guru` varchar(20) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','guru','bk') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id`, `username`, `password`, `nama`, `kode_guru`, `jenis_kelamin`, `email`, `role`, `created_at`, `updated_at`, `deleted_at`) VALUES
(11, 'admin', '$2y$10$QchxcBg.etuUEM9f3Ji0Pupkb2K.Cra9iMX.5PPtNLptFcTF88/pW', 'Pak Budi', 'ADM001', 'L', 'budi@guru.id', 'admin', '2026-02-12 20:25:13', NULL, NULL),
(12, 'guru1', '$2y$10$qIUwwoCRz7o4cb6UAKlnHOYJz5U90GgdFrImjTSYM6VF5cGaLm0LK', 'Pak Yoga', 'GR001', 'L', 'yoga@guru.id', 'guru', '2026-02-12 20:26:16', '2026-02-23 01:41:18', '2026-02-23 01:41:18'),
(13, 'bk1', '$2y$10$.4H2EkWR08Lgw6Onh.tQ2.D7lByXD2IqE2p1Nh3Z3tsvuHctxL9S.', 'Ibu Yeni', 'BK001', 'P', 'yeni@guru.id', 'bk', '2026-02-12 20:27:03', '2026-02-23 00:18:23', NULL),
(14, 'bk2', '$2y$10$iG.kRhdloxVZsfRhOcfRuOa61y1vNCQN2Y0RnWDwdmQRiJEvhslci', 'Pak Budi', 'ADM001', 'L', 'budi@guru.id', 'bk', '2026-02-20 00:42:37', NULL, NULL),
(15, 'wowo1', '$2y$10$aLoszwx8eIQVJcIMdjeU/uTI3TdN9R49VAbSnzWmqoi3BU5WjxUom', 'Prabowo', 'WOW123', 'L', 'wowo123@gmail.com', 'guru', '2026-02-20 07:00:08', '2026-02-23 00:15:16', '2026-02-23 00:15:16'),
(16, 'guru2', '$2y$10$j0dWSe6H0CS1ax0Swu2O7ONggAzf/Mmh93XiQDm0XOPYqjNbxabm2', 'Mis Tini', 'ING1', 'P', 'tini@gmail.com', 'guru', '2026-02-24 00:46:22', NULL, NULL),
(17, 'guru3', '$2y$10$79FKrKPHO2N8XjxCXr2G5.Wl64jiItlVqZOIVJSYR8Yft948xC7YG', 'ayu', 'guru', 'L', 'jajajj@gmail.com', 'guru', '2026-02-26 06:20:45', '2026-02-26 06:21:49', NULL),
(18, 'qwerty', '$2y$10$eu3Xq51s4SDFLxv5uqs2ruZiNIYsAmy5DrGeGPWydVrAnL5egu.ve', 'qwerty', 'qqqqq', 'L', 'bagusandika2118@gmail.com', 'guru', '2026-02-26 23:48:51', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_pelanggaran`
--

CREATE TABLE `jenis_pelanggaran` (
  `id` int NOT NULL,
  `kode_pelanggaran` varchar(20) DEFAULT NULL,
  `nama_pelanggaran` varchar(100) DEFAULT NULL,
  `sanksi_poin` int DEFAULT NULL,
  `deskripsi_sanksi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `jenis_pelanggaran`
--

INSERT INTO `jenis_pelanggaran` (`id`, `kode_pelanggaran`, `nama_pelanggaran`, `sanksi_poin`, `deskripsi_sanksi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'P001', 'Terlambat', 5, 'Terlambat masuk sekolah', '2026-02-04 01:06:32', NULL, '2026-02-06 02:43:35'),
(2, 'P002', 'Tidak Pakai Seragam', 20, 'Tidak sesuai atribut', '2026-02-04 01:06:32', '2026-02-23 00:35:40', NULL),
(3, 'P003', 'Bolos', 20, 'Tidak masuk tanpa keterangan', '2026-02-04 01:06:32', NULL, NULL),
(4, 'P004', 'Merokok', 25, 'Merokok di lingkungan sekolah', '2026-02-04 01:06:32', NULL, NULL),
(5, 'P005', 'Berkelahi', 30, 'Perkelahian antar siswa', '2026-02-04 01:06:32', NULL, NULL),
(7, 'P006', 'Main game dikelas', 30, 'mole', '2026-02-26 23:54:16', NULL, NULL),
(8, 'P007', 'panngdi', 30, 'makan dikelas', '2026-03-05 00:58:49', '2026-03-05 00:59:31', '2026-03-05 00:59:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int NOT NULL,
  `jenis_laporan` varchar(50) DEFAULT NULL,
  `id_surat` int DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orang_tua`
--

CREATE TABLE `orang_tua` (
  `id` int NOT NULL,
  `id_siswa` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `hubungan` enum('ayah','ibu') NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `orang_tua`
--

INSERT INTO `orang_tua` (`id`, `id_siswa`, `nama`, `hubungan`, `telp`, `pekerjaan`, `alamat`, `created_at`, `updated_at`, `deleted_at`) VALUES
(12, 12, 'Budi Saputra', 'ayah', '08123456789', 'Karyawan', 'Jl. Melati No.99', '2026-02-04 01:47:42', '2026-02-20 05:01:27', '2026-02-20 05:11:06'),
(13, 12, 'Siti Aminah', 'ibu', '08198765432', 'Ibu Rumah Tangga', 'Jl. Melati No.99', '2026-02-04 01:47:42', '2026-02-20 05:01:27', '2026-02-20 05:11:06'),
(14, 13, 'Ahmad Santoso', 'ayah', '0811111111', 'Wiraswasta', 'Jl. Merdeka No 10', '2026-02-12 20:18:57', NULL, '2026-02-20 05:11:11'),
(15, 13, 'Siti Aminah', 'ibu', '0822222222', 'Ibu Rumah Tangga', 'Jl. Merdeka No 10', '2026-02-12 20:18:58', NULL, '2026-02-20 05:11:11'),
(16, 14, 'Ahmad Santoso', 'ayah', '0811111111', 'Wiraswasta', 'Jl. Merdeka No 10', '2026-02-20 04:53:51', NULL, '2026-02-20 05:11:09'),
(17, 14, 'Siti Aminah', 'ibu', '0822222222', 'Ibu Rumah Tangga', 'Jl. Merdeka No 10', '2026-02-20 04:53:51', NULL, '2026-02-20 05:11:09'),
(18, 15, 'SADSA', 'ayah', '12312312', 'SDASDA', 'Sidakarya Street No.144 AD', '2026-02-20 04:57:16', NULL, '2026-02-20 05:10:43'),
(19, 15, 'SADASDA', 'ibu', '123123132', 'ASDASDA', 'Sidakarya Street No.144 AD', '2026-02-20 04:57:16', NULL, '2026-02-20 05:10:43'),
(20, 17, 'Prabowo Subianto', 'ayah', '08123456789', 'Presiden', 'Rumah Presiden, Jakarta Raya', '2026-02-20 05:12:59', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggaran`
--

CREATE TABLE `pelanggaran` (
  `id` int NOT NULL,
  `id_jenis_pelanggaran` int DEFAULT NULL,
  `id_siswa` int DEFAULT NULL,
  `poin` int DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pelanggaran`
--

INSERT INTO `pelanggaran` (`id`, `id_jenis_pelanggaran`, `id_siswa`, `poin`, `keterangan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(44, 3, 12, 20, 'Terlambat masuk kelas', '2026-02-12 20:29:00', NULL, '2026-02-24 00:38:45'),
(45, 3, 12, 20, 'Terlambat masuk kelas', '2026-02-12 20:29:04', NULL, '2026-02-24 00:38:50'),
(46, 3, 12, 20, 'Terlambat masuk kelas', '2026-02-12 20:29:18', NULL, '2026-02-24 00:38:54'),
(48, 2, 18, 20, 'anjjajjaj', '2026-02-23 01:03:03', NULL, '2026-02-24 00:38:59'),
(50, 2, 17, 20, 'Ga Bawa Dasi', '2026-02-24 00:39:27', NULL, NULL),
(51, 5, 17, 30, 'Gelud jir', '2026-02-24 00:59:08', NULL, NULL),
(52, 4, 17, 25, 'Vape', '2026-02-24 01:01:12', NULL, NULL),
(53, 3, 17, 20, 'Bolos', '2026-02-24 01:02:13', NULL, NULL),
(54, 3, 17, 20, 'Ayam', '2026-02-24 01:02:24', '2026-02-26 06:48:21', '2026-02-26 06:48:40'),
(55, 3, 23, 20, 'dihukum', '2026-02-26 06:50:02', NULL, NULL),
(56, 3, 24, 20, 'coli dikelas', '2026-02-26 23:52:33', NULL, '2026-02-26 23:52:37'),
(57, 7, 18, 30, 'mole', '2026-02-27 00:18:06', NULL, NULL),
(58, 5, 18, 30, 'pelanggaran', '2026-03-05 00:59:59', NULL, NULL),
(59, 3, 24, 20, 'bolos', '2026-03-05 01:07:38', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `nis` int NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `poin` int NOT NULL DEFAULT '0',
  `total_poin` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `username`, `password`, `nama`, `nis`, `kelas`, `jurusan`, `jenis_kelamin`, `alamat`, `no_telp`, `email`, `poin`, `total_poin`, `created_at`, `updated_at`, `deleted_at`) VALUES
(12, 'siswa3', '$2y$10$tL5LptZjdAzT3awGGnGCfOUZ0tgI5YFphr863vy3QvuFdi7l8oVQm', 'Dendra De Tama', 12301, 'XII RPL 2', 'RPL', 'L', 'Jl. Melati No.99', '081111111999', 'andi_update@siswa.id', -45, -45, '2026-02-04 01:47:42', '2026-02-20 05:01:27', '2026-02-20 05:11:06'),
(13, 'siswa5', '$2y$10$JMR5yPCYsXFoycQZ7CF6duq2oUfiqfUUjsv1aZCBq0s2NF/rGXaVm', 'Budi Santoso', 2026001, 'XI RPL 2', 'DKV', 'L', 'Jl. Merdeka No 10', '081234567890', 'budi@example.com', 0, 0, '2026-02-12 20:18:57', NULL, '2026-02-20 05:11:11'),
(14, 'siswa2', '$2y$10$44hGJgEULBftNgf3jH1jp.ImTFciEf8tsQcAkdHvViwSONwUhE6.K', 'Budi Santoso', 2026001, 'X RPL 2', 'TKJ', 'L', 'Jl. Merdeka No 10', '081234567890', 'budi@example.com', 0, 0, '2026-02-20 04:53:51', NULL, '2026-02-20 05:11:09'),
(15, 'deden', '$2y$10$m915OSQo/8u.p7rJRBIYF.K1sVc/ipA3Eml/l9luSfpDcY0cIuOam', 'Dendra De Tama', 6672, 'XII RPL 2', 'AN', 'L', 'Sidakarya Street No.144 AD', '081239021528', 'dendradetama2@gmail.com', 0, 0, '2026-02-20 04:57:16', NULL, '2026-02-20 05:10:43'),
(17, 'siswa1', '$2y$10$9se1gXsP0wtyDcHJR5iK0u.tm3KaXsdrsx0WFmc3rDcf.dRTx9F/C', 'I Putu Andhica Dhinata', 6672, 'XI', 'RPL ', 'L', 'Sidakarya Street No.144 AD', '081239021528', 'andhica@gmail.com', 95, 95, '2026-02-20 05:12:59', NULL, NULL),
(18, 'bagus', '$2y$10$rImOHikMXEyuNxWv//CvXe33d7bcEFi//4t5FL/fbPowmT7sMMyo2', 'andhica', 6685, 'XII RPL 2', 'RPL', 'L', 'jawa', '0958995889', 'bsgus@gmail.com', 60, 60, '2026-02-22 23:20:01', '2026-02-23 00:20:41', NULL),
(23, 'siswa6', '$2y$10$iTrVMeCo736pRL/.4xjc4.rhmqzN/kFv2HsybWqH5tyxyf0T/UXm6', 'anjas', 6678, 'XII RPL 3', 'RPL', 'L', 'gianyar', '09389393939', 'baba@gmail.com', 20, 20, '2026-02-26 06:32:28', '2026-03-04 00:56:52', NULL),
(24, 'edy luke', '$2y$10$iy7U80bxxUVLBFjgedLiiOz3zj0bxUraMVjiSDk22.BI4UPgjdRWW', 'Bryant', 1200, 'XII TKJ', 'TKJ', 'L', '6767767766767', '2308432742', 'rusty@gmail.com', 20, 20, '2026-02-26 23:52:09', NULL, NULL),
(26, 'siswa', '$2y$10$yLtbS36yEJnq01YvR.Sr3.nc0X/tjCu4ChGnCm4cpTHwclJA/xMIW', 'panji', 4456, 'XII RPL 3', 'TKJ', 'L', 'tabanan', '086373', 'panji233@gmail.com', 0, 0, '2026-03-05 00:56:02', '2026-03-05 00:57:48', '2026-03-05 00:57:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat`
--

CREATE TABLE `surat` (
  `id` int NOT NULL,
  `jenis_surat` varchar(50) DEFAULT NULL,
  `nomor_surat` varchar(50) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `id_siswa` int DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `jenis_pelanggaran`
--
ALTER TABLE `jenis_pelanggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_laporan_surat` (`id_surat`);

--
-- Indeks untuk tabel `orang_tua`
--
ALTER TABLE `orang_tua`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orangtua_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pelanggaran_jenis` (`id_jenis_pelanggaran`),
  ADD KEY `fk_pelanggaran_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_surat_siswa` (`id_siswa`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `jenis_pelanggaran`
--
ALTER TABLE `jenis_pelanggaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `orang_tua`
--
ALTER TABLE `orang_tua`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `surat`
--
ALTER TABLE `surat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `fk_laporan_surat` FOREIGN KEY (`id_surat`) REFERENCES `surat` (`id`);

--
-- Ketidakleluasaan untuk tabel `orang_tua`
--
ALTER TABLE `orang_tua`
  ADD CONSTRAINT `fk_orangtua_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`);

--
-- Ketidakleluasaan untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD CONSTRAINT `fk_pelanggaran_jenis` FOREIGN KEY (`id_jenis_pelanggaran`) REFERENCES `jenis_pelanggaran` (`id`),
  ADD CONSTRAINT `fk_pelanggaran_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`);

--
-- Ketidakleluasaan untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `fk_surat_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;