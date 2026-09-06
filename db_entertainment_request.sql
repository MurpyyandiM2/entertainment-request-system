-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Sep 2026 pada 19.47
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_entertainment_request`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_requests`
--

CREATE TABLE `entertainment_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `request_no` varchar(255) NOT NULL,
  `request_date` date NOT NULL,
  `company` varchar(255) NOT NULL,
  `guest_name` varchar(255) NOT NULL,
  `no_person` int(11) NOT NULL,
  `department` varchar(255) NOT NULL,
  `entertainer` varchar(255) DEFAULT NULL,
  `time` time DEFAULT NULL,
  `date` date NOT NULL,
  `place` varchar(255) NOT NULL,
  `items_order` text DEFAULT NULL,
  `purpose` text NOT NULL,
  `expected_revenue` decimal(15,2) DEFAULT 0.00,
  `ytd_revenue` decimal(15,2) DEFAULT 0.00,
  `last_year_revenue` decimal(15,2) DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `rejection_reason` text DEFAULT NULL,
  `acknowledged_at` datetime DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `authorized_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `entertainment_requests`
--

INSERT INTO `entertainment_requests` (`id`, `user_id`, `request_no`, `request_date`, `company`, `guest_name`, `no_person`, `department`, `entertainer`, `time`, `date`, `place`, `items_order`, `purpose`, `expected_revenue`, `ytd_revenue`, `last_year_revenue`, `status`, `rejection_reason`, `acknowledged_at`, `approved_at`, `authorized_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'REQ-2026-0001', '2026-09-02', 'PT MAHAKAM EKAGRAHA', 'Murphy', 23, 'Finance', NULL, NULL, '2026-09-01', 'Legran', NULL, 'jajan', 0.00, 0.00, 0.00, 'Rejected', 'ini kenapa beginih', NULL, NULL, NULL, '2026-09-01 17:08:21', '2026-09-02 23:51:39'),
(2, 1, 'REQ-2026-0002', '2026-09-02', 'PT MAHAKAM EKAGRAHA', 'ARKA', 3, 'Legran', NULL, NULL, '2026-09-02', 'Legran', NULL, 'jajan', 0.00, 0.00, 0.00, 'Approved', NULL, '2026-09-03 06:51:15', '2026-09-03 06:52:08', NULL, '2026-09-01 17:22:19', '2026-09-02 23:52:08'),
(3, 1, 'REQ-2026-0003', '2026-09-02', 'PT MAHAKAM EKAGRAHA', 'Riski', 33, 'Legran', NULL, NULL, '2026-09-01', 'Ballroom', NULL, 'jajan', 0.00, 0.00, 0.00, 'Rejected', 'tidak jelas', NULL, NULL, NULL, '2026-09-01 17:38:54', '2026-09-02 23:13:29'),
(4, 2, 'REQ-2026-0004', '2026-09-02', 'PT MAHAKAM EKAGRAHA', 'Ardi', 3, 'Legran', NULL, NULL, '2026-09-01', 'Legran', NULL, 'ajaan', 0.00, 0.00, 0.00, 'Authorized', NULL, '2026-09-02 01:01:58', '2026-09-02 01:02:22', '2026-09-02 01:02:39', '2026-09-01 17:50:13', '2026-09-01 18:02:39'),
(5, 1, 'REQ-2026-0005', '2026-09-03', 'PT MAHAKAN EKAGRAHA', 'WILDAN', 1, 'Finance', 'ZAKI', '10:10:00', '2020-10-10', 'Ballroom Lt 2', '2x buffet', 'JAJAN DONG', 1000000.00, 1000000.00, 1000000.00, 'Acknowledged', NULL, '2026-09-03 23:56:27', NULL, NULL, '2026-09-03 16:41:49', '2026-09-03 16:56:27'),
(6, 2, 'REQ/CS/09/26/0005', '2026-09-04', 'PT MAHAKAM EKAGRAHA', 'RIZKI', 1, 'Legran', 'Rizki', '12:12:00', '2020-10-10', 'Jakarta', '2x Buffet', 'Makan', 9000000.00, 9000000.00, 9000000.00, 'Rejected', 'Please Come to me', NULL, NULL, NULL, '2026-09-03 17:14:44', '2026-09-03 17:28:24'),
(7, 2, 'REQ/LEG/09/26/0006', '2026-09-04', 'PT MAHAKAM EKAGRAHA', 'Ridwan', 1, 'Legran', 'Ridwan', '00:12:00', '2020-12-12', 'Legran', 'buffet 2x', 'Jajan Jajan ajah', 12312312.00, 12312312.00, 123123123.00, 'Approved', NULL, '2026-09-04 00:28:07', '2026-09-04 00:30:48', NULL, '2026-09-03 17:25:54', '2026-09-03 17:30:48');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `entertainment_requests`
--
ALTER TABLE `entertainment_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `entertainment_requests_request_no_unique` (`request_no`),
  ADD KEY `entertainment_requests_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `entertainment_requests`
--
ALTER TABLE `entertainment_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `entertainment_requests`
--
ALTER TABLE `entertainment_requests`
  ADD CONSTRAINT `entertainment_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
