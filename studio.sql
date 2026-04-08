-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Nov 2025 pada 12.10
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
-- Database: `studio`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_paket`
--

CREATE TABLE `detail_paket` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paket_id` bigint(20) UNSIGNED NOT NULL,
  `tipe_paket` varchar(255) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_paket`
--

INSERT INTO `detail_paket` (`id`, `paket_id`, `tipe_paket`, `harga`, `deskripsi`, `foto`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Basic', 100000, 'Basic menawarkan studio yang bla bla blaa', '1761926881_39ca891175904c70d22f.jpeg', '2025-10-31 09:08:01', '2025-10-31 09:08:01', NULL),
(2, 2, 'Standart', 130000, 'Standart blalalalalalalallaa', '1761927148_b3e3429421b22e89bc56.jpg', '2025-10-31 09:12:28', '2025-11-01 08:30:01', NULL),
(3, 3, 'VIP', 120000, 'hththjtrhrhrhyreet4y', '1762162865_e361886209a8ad005a25.jpg', '2025-11-03 02:41:05', '2025-11-03 02:41:05', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pemesanan`
--

CREATE TABLE `detail_pemesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pemesanan_id` bigint(20) UNSIGNED NOT NULL,
  `detail_paket_id` bigint(20) UNSIGNED NOT NULL,
  `jam_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_pemotretan` date NOT NULL,
  `harga_bayar` int(10) UNSIGNED NOT NULL,
  `status_proses` enum('diproses','disetujui','ditolak','selesai') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pemesanan`
--

INSERT INTO `detail_pemesanan` (`id`, `pemesanan_id`, `detail_paket_id`, `jam_id`, `tgl_pemotretan`, `harga_bayar`, `status_proses`, `created_at`, `updated_at`, `deleted_at`) VALUES
(34, 18, 2, 2, '2025-11-02', 130000, 'diproses', '2025-11-01 12:39:20', '2025-11-01 12:39:20', NULL),
(35, 18, 1, 2, '2025-11-04', 100000, 'diproses', '2025-11-01 12:39:20', '2025-11-01 12:39:20', NULL),
(36, 19, 2, 2, '2025-11-17', 130000, 'disetujui', '2025-11-01 12:54:36', '2025-11-03 02:29:34', NULL),
(37, 19, 1, 1, '2025-11-09', 100000, 'selesai', '2025-11-01 12:54:36', '2025-11-03 02:29:34', NULL),
(38, 20, 2, 1, '2025-11-02', 130000, 'ditolak', '2025-11-01 12:57:33', '2025-11-01 20:00:24', '2025-11-01 20:00:24'),
(39, 21, 3, 2, '2025-11-10', 120000, 'diproses', '2025-11-03 02:49:42', '2025-11-03 02:49:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jam`
--

CREATE TABLE `jam` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dari_jam` varchar(255) NOT NULL,
  `sampai_jam` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jam`
--

INSERT INTO `jam` (`id`, `dari_jam`, `sampai_jam`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '11:00', '12:00', '2025-10-31 09:34:27', '2025-10-31 09:35:33', NULL),
(2, '09:00', '10:00', '2025-10-31 09:35:10', '2025-10-31 09:35:10', NULL),
(3, '12:00', '13:00', '2025-11-01 08:31:16', '2025-11-01 08:31:16', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket`
--

CREATE TABLE `paket` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_paket` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `paket`
--

INSERT INTO `paket` (`id`, `nama_paket`, `foto`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Maternity', '1761910315_cc90c0d014381ec2da86.jpeg', '2025-10-31 04:30:49', '2025-10-31 04:31:55', NULL),
(2, 'Wedding', '1761910407_5a80471e41a612478e59.jpg', '2025-10-31 04:32:42', '2025-11-01 08:27:56', NULL),
(3, 'Self Photo', '1762162651_15023342fd9311c5403a.jpg', '2025-11-03 02:37:31', '2025-11-03 02:37:31', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_pesan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `user_id`, `tgl_pesan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(18, 4, '2025-11-01', '2025-11-01 12:39:20', '2025-11-01 12:39:20', NULL),
(19, 4, '2025-11-01', '2025-11-01 12:54:36', '2025-11-01 12:54:36', NULL),
(20, 4, '2025-11-01', '2025-11-01 12:57:33', '2025-11-01 20:00:24', '2025-11-01 20:00:24'),
(21, 4, '2025-11-03', '2025-11-03 02:49:42', '2025-11-03 02:49:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` varchar(255) NOT NULL,
  `pemesanan_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `total_harga` int(10) UNSIGNED NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `pemesanan_id`, `tgl_bayar`, `total_harga`, `bukti_pembayaran`, `created_at`, `updated_at`, `deleted_at`) VALUES
('TRX-20251101-135843', 19, '2025-11-02', 230000, 'bukti_19_1762026897.jpg', '2025-11-01 12:54:57', '2025-11-01 12:54:57', NULL),
('TRX-20251101-350C2F', 18, '2025-11-02', 230000, 'bukti_18_1762026131.jpg', '2025-11-01 12:42:11', '2025-11-01 12:42:11', NULL),
('TRX-20251101-350C2G', 20, '2025-11-02', 130000, 'wkwkwk.jpg', '2025-11-02 02:59:23', '2025-11-01 20:00:24', '2025-11-01 20:00:24'),
('TRX-20251103-F1215F', 21, '2025-11-04', 120000, 'bukti_21_1762163423.jpg', '2025-11-03 02:50:23', '2025-11-03 02:50:23', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` varchar(255) NOT NULL,
  `ulasan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasan`
--

INSERT INTO `ulasan` (`id`, `user_id`, `rating`, `ulasan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, '4', 'Pelayanannya cepat dan hasil fotonya keren banget! Bakal balik lagi deh.', '2025-10-31 20:46:24', '2025-10-31 20:46:24', NULL),
(2, 4, '5', 'Pelayanannya cepat dan hasil fotonya keren banget! Bakal balik lagi deh.', '2025-10-31 20:47:09', '2025-10-31 20:47:09', NULL),
(3, 4, '3', 'return redirect()->to(\'/index#ulasan\')->with(\'success\', \'Ulasan berhasil dikirim!\');', '2025-10-31 20:48:27', '2025-11-01 08:44:22', '2025-11-01 08:44:22'),
(4, 4, '4', 'pelllllllllllllllllllllllllllllllllllllllllllllllllll', '2025-11-01 19:51:04', '2025-11-01 19:51:04', NULL),
(5, 4, '4', 'bnynymk', '2025-11-03 02:52:38', '2025-11-03 02:52:38', NULL),
(6, 4, '4', 'bnynymk', '2025-11-03 02:52:38', '2025-11-03 02:52:38', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `no_hp`, `password`, `role`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'yanzi', 'yanuarriziq47@gmail.com', '+6282324701257', '$2y$10$XZmLHMCqVQhv/DFZc/LAQuBslm1pQRIigwGFSHo1Zg97gGkE3Grze', 'admin', '2025-10-31 03:42:55', '2025-11-01 13:14:58', NULL),
(2, 'gyciryvyhy', 'bycyd@mailinator.com', '+1 (179) 766-6717', '$2y$10$Utsx1.QeKbjjWQjsGbULROdpLDeMnyMbGvqlfvWvTXa9aLC1uL9pS', 'pelanggan', '2025-10-31 03:47:11', '2025-10-31 03:47:45', NULL),
(3, 'pevihumm', 'lalucu@mailinator.com', '+1 (239) 459-4169', '$2y$10$/5Nzq3OwV0MYtCNhKC6o1.CpsdJrEubI21xhWGU0HT/gi5uV2YiJK', 'pelanggan', '2025-10-31 03:51:44', '2025-11-01 08:26:45', NULL),
(4, 'yanu_arrr', 'nuve@mailinator.com', '+1 (654) 528-6949', '$2y$10$4Rl8/krVSEfYPT1GAl9HZuG4PTx9t51snZuEADZYIUp1.UQ.MYy7C', 'pelanggan', '2025-10-31 19:49:25', '2025-10-31 19:49:25', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_paket`
--
ALTER TABLE `detail_paket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_paket` (`paket_id`);

--
-- Indeks untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_paket_id` (`detail_paket_id`),
  ADD KEY `pemesanan_id` (`pemesanan_id`),
  ADD KEY `jam_id` (`jam_id`);

--
-- Indeks untuk tabel `jam`
--
ALTER TABLE `jam`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemesanan_id` (`pemesanan_id`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_paket`
--
ALTER TABLE `detail_paket`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `jam`
--
ALTER TABLE `jam`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `paket`
--
ALTER TABLE `paket`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_paket`
--
ALTER TABLE `detail_paket`
  ADD CONSTRAINT `detail_paket_ibfk_1` FOREIGN KEY (`paket_id`) REFERENCES `paket` (`id`);

--
-- Ketidakleluasaan untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD CONSTRAINT `detail_pemesanan_ibfk_1` FOREIGN KEY (`detail_paket_id`) REFERENCES `detail_paket` (`id`),
  ADD CONSTRAINT `detail_pemesanan_ibfk_2` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`),
  ADD CONSTRAINT `detail_pemesanan_ibfk_3` FOREIGN KEY (`jam_id`) REFERENCES `jam` (`id`);

--
-- Ketidakleluasaan untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`);

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
