-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for sistem_membership_gym
CREATE DATABASE IF NOT EXISTS `sistem_membership_gym` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sistem_membership_gym`;

-- Dumping structure for table sistem_membership_gym.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.cache: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.cache_locks: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.jobs: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.job_batches: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.members
CREATE TABLE IF NOT EXISTS `members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paket` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `durasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `berakhir` date DEFAULT NULL,
  `status` enum('Aktif','Expired','Belum Aktif') COLLATE utf8mb4_unicode_ci DEFAULT 'Belum Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  UNIQUE KEY `members_user_id_unique` (`user_id`),
  CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.members: ~5 rows (approximately)
INSERT INTO `members` (`id`, `kode`, `nama`, `no_hp`, `paket`, `durasi`, `mulai`, `berakhir`, `status`, `created_at`, `updated_at`, `user_id`) VALUES
	(2, 'GYM-0002', 'Siti Nurfadilah', '081234567890', 'Basic', '3 Bulan', '2026-12-14', '2027-02-14', 'Expired', '2026-12-14 01:53:19', '2026-12-15 17:52:28', NULL),
	(3, 'GYM-0003', 'Yoga', '081234567890', 'Premium', '6 Bulan', '2026-12-14', '2027-06-14', 'Aktif', '2026-12-14 19:44:09', '2026-12-14 21:15:40', 5),
	(4, 'GYM-0004', 'Ifta Dila Salsabila', '081234567890', 'Basic', '3 Bulan', '2026-12-15', '2027-03-15', 'Aktif', '2026-12-14 21:15:40', '2026-12-15 00:46:04', 6),
	(5, 'GYM-0005', 'Laily Ratna Agustina', '081234567890', 'VIP', '12 Bulan', '2026-12-15', '2027-12-15', 'Aktif', '2026-12-15 02:29:19', '2026-12-15 02:29:19', 7),
	(6, 'GYM-0006', 'Dian', '081234567890', 'Premium', '6 Bulan', '2026-12-15', '2027-06-15', 'Aktif', '2026-12-15 02:46:19', '2026-12-15 02:46:19', 8),
	(7, 'GYM-0007', 'Puspita', '081234567890', 'Basic', '3 Bulan', '2026-12-15', '2027-03-15', 'Aktif', '2026-12-15 03:45:28', '2026-12-15 03:45:28', 9),
	(8, 'GYM-0008', 'Budi Wira Santoso', '081234567890', 'Basic', '3 Bulan', '2026-12-15', '2027-03-15', 'Aktif', '2026-12-15 06:11:54', '2026-12-15 06:41:58', 10),
	(9, 'GYM-0009', 'Andi Budiman', '081234567890', 'Basic', '3 Bulan', '2026-12-15', '2027-03-15', 'Aktif', '2026-12-15 07:15:15', '2026-12-15 07:15:15', 11),
	(10, 'GYM-0010', 'Sari', '081234567890', 'Premium', '6 Bulan', '2026-12-16', '2027-06-16', 'Aktif', '2026-12-15 18:56:43', '2026-12-15 18:56:43', 12);

-- Dumping structure for table sistem_membership_gym.memberships
CREATE TABLE IF NOT EXISTS `memberships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.memberships: ~0 rows (approximately)

-- Dumping structure for table sistem_membership_gym.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.migrations: ~8 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000001_create_cache_table', 1),
	(2, '0001_01_01_000002_create_jobs_table', 1),
	(3, '2026_12_07_072424_create_memberships_table', 1),
	(4, '2026_12_11_104549_create_pakets_table', 1),
	(5, '2026_12_11_154226_create_users_table', 1),
	(6, '2026_12_11_155802_create_sessions_table', 2),
	(7, '2026_12_14_065240_rename_deskripsi_to_durasi_in_pakets_table', 3),
	(8, '2026_12_14_075038_create_members_table', 4),
	(9, '2026_12_14_092822_create_transaksis_table', 5),
	(10, '2026_12_15_023551_add_user_id_to_members_table', 6);

-- Dumping structure for table sistem_membership_gym.pakets
CREATE TABLE IF NOT EXISTS `pakets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int unsigned NOT NULL,
  `durasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` json NOT NULL,
  `status` enum('Aktif','Tidak Aktif') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.pakets: ~3 rows (approximately)
INSERT INTO `pakets` (`id`, `nama`, `harga`, `durasi`, `kategori`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Basic', 900000, '3 Bulan', '["Akses Alat Gym Lengkap", "Loker & Kamar Mandi"]', 'Aktif', '2026-12-11 09:52:38', '2026-12-14 00:02:15'),
	(2, 'Premium', 1650000, '6 Bulan', '["Akses Alat Gym Lengkap", "Loker & Kamar Mandi", "Air Minum Gratis", "Handuk Gratis"]', 'Aktif', '2026-12-11 09:52:52', '2026-12-14 00:02:32'),
	(3, 'VIP', 3000000, '12 Bulan', '["Akses Alat Gym Lengkap", "Loker & Kamar Mandi", "Air Minum Gratis", "Handuk Gratis", "Souvenir Eksklusif Tumblr Gymora", "Akses Sauna & Area VIP"]', 'Aktif', '2026-12-11 09:53:13', '2026-12-14 00:02:51');

-- Dumping structure for table sistem_membership_gym.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.sessions: ~3 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('0qSIyXsrJU6yW148vOqEliuVkIA4TkGBm2eI2cte', NULL, '127.0.0.1', 'Veritrans', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiaXdEcVJzYUZoNVdVM3p2aFpYU3pwbUtFM0xQZUdORVB6UFkyNDFYcyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797386203),
	('aNFmOqruWICpqzsPDpbQ2iUjrnAzWAVDxYQsxRD1', NULL, '127.0.0.1', 'Veritrans', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiV3hiUW9SeWVJbDBaVVc0UzMyWWZaSDZaSUpXWXhYNlVnWkxsZzVOZiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797386138),
	('rqnUzp2KpjV0kW35Z2cuT6ecGuDyzz8MpNh4UCNC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2pOcThGOUlpZUltc3djV0pWcnVPQ0Jka2x4RjBIa2t3d3M1YnViUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1797387184);

-- Dumping structure for table sistem_membership_gym.transaksis
CREATE TABLE IF NOT EXISTS `transaksis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `paket_id` bigint unsigned DEFAULT NULL,
  `jumlah` int unsigned NOT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Pending','Lunas','Gagal','Kadaluarsa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `tanggal_bayar` datetime DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_berakhir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaksis_kode_transaksi_unique` (`kode_transaksi`),
  KEY `transaksis_user_id_foreign` (`user_id`),
  KEY `transaksis_paket_id_foreign` (`paket_id`),
  CONSTRAINT `transaksis_paket_id_foreign` FOREIGN KEY (`paket_id`) REFERENCES `pakets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transaksis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.transaksis: ~26 rows (approximately)
INSERT INTO `transaksis` (`id`, `kode_transaksi`, `user_id`, `paket_id`, `jumlah`, `snap_token`, `metode_pembayaran`, `status`, `tanggal_bayar`, `tanggal_mulai`, `tanggal_berakhir`, `created_at`, `updated_at`) VALUES
	(1, 'TRX-20261214095551-4', 4, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 02:55:51', '2026-12-14 02:55:51'),
	(2, 'TRX-20261214095839-4', 4, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 02:58:39', '2026-12-14 02:58:39'),
	(3, 'TRX-20261214104939-4', 4, 1, 900000, 'd1e492e7-a841-4c53-9edd-5bbb7fcbd47b', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 03:49:39', '2026-12-14 03:49:40'),
	(4, 'TRX-20261214111231-4', 4, 1, 900000, '95d27cfb-dfd9-46d3-b4e4-346400f87a61', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 04:12:31', '2026-12-14 04:12:33'),
	(5, 'TRX-20261214111521-4', 4, 1, 900000, '78e67e8f-21ae-4fb9-9579-970ebddd20e4', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 04:15:21', '2026-12-14 04:15:22'),
	(6, 'TRX-20261214112217-4', 4, 1, 900000, '4b677ec0-46b0-4306-8406-8abbeffe913a', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 04:22:17', '2026-12-14 04:22:19'),
	(7, 'TRX-20261214113700-4', 4, 1, 900000, '89df05c9-f1be-4513-833a-0e8acab7fd06', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 04:37:00', '2026-12-14 04:37:01'),
	(8, 'TRX-20261214142805-4', 4, 1, 900000, 'cb11b99e-8169-4c60-b120-29973c0b422e', NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:28:05', '2026-12-14 07:28:06'),
	(9, 'TRX-20261214143457-5', 5, 1, 900000, '0956add0-0d23-4d4d-96b1-2a7e031703bf', NULL, 'Kadaluarsa', NULL, NULL, NULL, '2026-12-14 07:34:57', '2026-12-15 07:36:20'),
	(10, 'TRX-20261214143634-5', 5, 2, 1650000, '5f8f71e0-8979-4afa-a998-554c4836c33d', 'credit_card', 'Lunas', '2026-12-14 15:47:20', '2026-12-14', '2027-06-14', '2026-12-14 07:36:34', '2026-12-14 08:47:20'),
	(11, 'TRX-20261214144033-5', 5, 2, 1650000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:40:33', '2026-12-14 07:40:33'),
	(12, 'TRX-20261214144138-5', 5, 2, 1650000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:41:38', '2026-12-14 07:41:38'),
	(13, 'TRX-20261214144213-5', 5, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:42:13', '2026-12-14 07:42:13'),
	(14, 'TRX-20261214144436-5', 5, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:44:36', '2026-12-14 07:44:36'),
	(15, 'TRX-20261214145246-5', 5, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 07:52:46', '2026-12-14 07:52:46'),
	(16, 'TRX-20261214150016-5', 5, 1, 900000, NULL, NULL, 'Pending', NULL, NULL, NULL, '2026-12-14 08:00:16', '2026-12-14 08:00:16'),
	(17, 'TRX-20261214151355-5', 5, 1, 900000, '3f556006-3c1d-4630-a0e4-1b09410f14b1', 'credit_card', 'Lunas', '2026-12-14 15:35:27', '2026-12-14', '2027-01-14', '2026-12-14 08:13:55', '2026-12-14 08:35:27'),
	(18, 'TRX-20261214152205-5', 5, 2, 1650000, 'e02f15bb-443c-40e6-bf95-f4a824c09c8a', 'credit_card', 'Gagal', '2026-12-14 15:27:16', '2026-12-14', '2027-01-14', '2026-12-14 08:22:05', '2026-12-14 08:30:45'),
	(19, 'TRX-20261214152555-5', 5, 2, 1650000, '11b21be1-f22b-481d-bc91-317a71345cd2', 'credit_card', 'Lunas', '2026-12-14 15:26:48', '2026-12-14', '2027-01-14', '2026-12-14 08:25:55', '2026-12-14 08:26:48'),
	(20, 'TRX-20261214154244-5', 5, 1, 900000, 'b4fe5c7a-e07d-45a7-8231-961ed16e5b3c', 'credit_card', 'Lunas', '2026-12-14 15:43:12', '2026-12-14', '2027-03-14', '2026-12-14 08:42:44', '2026-12-14 08:43:12'),
	(21, 'TRX-20261215021738-5', 5, 1, 900000, '11597f31-8621-4926-901e-2ee4bec81f6b', 'credit_card', 'Lunas', '2026-12-15 02:19:11', '2026-12-15', '2027-03-15', '2026-12-14 19:17:38', '2026-12-14 19:19:11'),
	(22, 'TRX-20261215040733-6', 6, 1, 900000, '4885b5a1-7e41-4179-a9ab-a5c272e90f30', 'credit_card', 'Lunas', '2026-12-15 04:09:08', '2026-12-15', '2027-03-15', '2026-12-14 21:07:33', '2026-12-14 21:09:08'),
	(23, 'TRX-20261215092840-7', 7, 3, 3000000, '7bb6d049-1dd9-453a-b56e-7f5af987463f', 'credit_card', 'Lunas', '2026-12-15 09:29:19', '2026-12-15', '2027-12-15', '2026-12-15 02:28:40', '2026-12-15 02:29:19'),
	(24, 'TRX-20261215094530-8', 8, 2, 1650000, '6e4a15de-06aa-4ed3-a6e7-eca7f54e8ac6', 'credit_card', 'Lunas', '2026-12-15 09:46:19', '2026-12-15', '2027-06-15', '2026-12-15 02:45:30', '2026-12-15 02:46:19'),
	(25, 'TRX-20261215104048-9', 9, 1, 900000, '73707512-9c0e-4af3-9f40-397a6ffb2dbd', NULL, 'Kadaluarsa', NULL, NULL, NULL, '2026-12-15 03:40:48', '2026-12-15 03:57:01'),
	(26, 'TRX-20261215104449-9', 9, 1, 900000, '50279b39-e800-4821-bb54-bf947906a4f8', NULL, 'Pending', NULL, NULL, NULL, '2026-12-15 03:44:49', '2026-12-15 03:44:50'),
	(27, 'TRX-20261215104500-9', 9, 1, 900000, 'cde930b7-a836-4218-a20e-4174a84c6f76', 'credit_card', 'Lunas', '2026-12-15 10:45:28', '2026-12-15', '2027-03-15', '2026-12-15 03:45:00', '2026-12-15 03:45:28'),
	(28, 'TRX-20261215130718-10', 10, 1, 900000, 'd49b5b7a-1924-4c82-b7d7-f9dce520120b', 'qris', 'Lunas', '2026-12-15 13:11:54', '2026-12-15', '2027-03-15', '2026-12-15 06:07:18', '2026-12-15 06:11:54'),
	(29, 'TRX-20261215141448-11', 11, 1, 900000, '4999e21f-fac1-46b5-bd7c-7026292c0a6f', 'qris', 'Lunas', '2026-12-15 14:15:15', '2026-12-15', '2027-03-15', '2026-12-15 07:14:48', '2026-12-15 07:15:15'),
	(30, 'TRX-20261216015528-12', 12, 2, 1650000, 'de6cfcad-7a8f-46de-b11e-d5645fe6e4a5', 'qris', 'Lunas', '2026-12-16 01:56:43', '2026-12-16', '2027-06-16', '2026-12-15 18:55:28', '2026-12-15 18:56:43');

-- Dumping structure for table sistem_membership_gym.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `paket_id` bigint unsigned DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_paket_id_foreign` (`paket_id`),
  CONSTRAINT `users_paket_id_foreign` FOREIGN KEY (`paket_id`) REFERENCES `pakets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_membership_gym.users: ~11 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `no_hp`, `password`, `role`, `paket_id`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', 'admin@gymora.test', NULL, '$2y$12$CHv2S6t2ph1OSN1MrDtdE.TYf4BXquOT8tuRHt3bsuKGiqARlI9Pi', 'admin', NULL, NULL, '2026-12-11 08:54:36', '2026-12-11 08:54:36'),
	(2, 'dian', 'dian@test.com', '088233165112', '$2y$12$3aABih/b68sSPJ835BSTz.DozEczU.lUioI8bu5ADBhyI77mcYtFu', 'member', NULL, NULL, '2026-12-12 01:05:01', '2026-12-12 01:05:01'),
	(3, 'Laily Ratna Agustina', 'laily@test.com', '081234567890', '$2y$12$cN4t/5vM0TZGLaeNDbl3BuuT/Ab2mTfEeXNtj4m3xx51YWwcEj5PK', 'member', NULL, NULL, '2026-12-14 02:44:30', '2026-12-14 02:44:30'),
	(4, 'Laily Ratna Agustina', 'ratna@test.com', '081234567890', '$2y$12$p39pyAi2oUY2fM8E9ML6BefufXeq7ELd25LnDlwft6ITRYYofNJcy', 'member', NULL, NULL, '2026-12-14 02:49:32', '2026-12-14 02:49:32'),
	(5, 'Yoga', 'yoga@test.com', '081234567890', '$2y$12$XVjuEe9oYfLs1whwyVyi5.VglMPcIB4dnV8KfYtxFVxkQQY84V1Mi', 'member', 1, NULL, '2026-12-14 07:34:38', '2026-12-14 19:19:11'),
	(6, 'Ifta Dila Salsabila', 'ifta@test.com', '081234567890', '$2y$12$iQ86oed1bds24VR8QBmsyupgyBpPFtwmQTaWUzJT8ezeUZSa0N6sy', 'member', 1, NULL, '2026-12-14 21:07:27', '2026-12-15 00:46:04'),
	(7, 'Laily Ratna Agustina', 'lailyratna@test.com', '081234567890', '$2y$12$Dyw5MrtNMGBNSxKohB.G9ugnZUSKoSN2IgKWewmCzBC97LXK.ZNLy', 'member', 3, NULL, '2026-12-15 02:28:12', '2026-12-15 02:29:19'),
	(8, 'Dian', 'dianpus@test.com', '081234567890', '$2y$12$eD6bdgQINtzy7o5DghProOB8py9nkS41nSLWxCZsMH794P7WM/T9u', 'member', 2, NULL, '2026-12-15 02:44:46', '2026-12-15 02:46:19'),
	(9, 'Puspita', 'puspita@test.com', '081234567890', '$2y$12$BtHLq8JOy3C3UO.XQFwsAeFnSXZzhXsT3r531AcqZpKBiPyPGW6EK', 'member', 1, NULL, '2026-12-15 03:40:37', '2026-12-15 03:45:28'),
	(10, 'Budi Wira Santoso', 'budi@test.com', '081234567890', '$2y$12$6A12CSayS.WR9eDuaDJItON6EbB6J9JN/SLwD/qrAdH4ZC2PH20ja', 'member', 1, NULL, '2026-12-15 06:07:05', '2026-12-15 06:41:58'),
	(11, 'Andi Budiman', 'andi@test.com', '081234567890', '$2y$12$qRFNSvUAc5xsG0kSxPibfOqbNnA43hVmGS6vS3KeRqWKFUYzJ4g6q', 'member', 1, NULL, '2026-12-15 07:14:36', '2026-12-15 07:15:15'),
	(12, 'Sari', 'sari@test.com', '081234567890', '$2y$12$zUkpKk6wd3Q43AjpfSOH3.ZDxaV.2fyiVevgMGTt/fuVEGbzvVr7e', 'member', 2, NULL, '2026-12-15 18:55:20', '2026-12-15 18:56:43');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
