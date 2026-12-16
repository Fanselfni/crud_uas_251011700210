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


-- Dumping database structure for db_uas_251011700210
CREATE DATABASE IF NOT EXISTS `db_uas_251011700210` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_b12d847e`;

-- Dumping structure for table db_uas_251011700210.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.cache: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.cache_locks: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.jobs: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.job_batches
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

-- Dumping data for table db_uas_251011700210.job_batches: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.migrations: ~1 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_14_125916_create_parkirs_table', 1),
	(5, '2026_12_15_000000_add_username_to_users_table', 1);

-- Dumping structure for table db_uas_251011700210.parkirs
CREATE TABLE IF NOT EXISTS `parkirs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_parkir` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_plat` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kendaraan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pemilik` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_masuk` datetime NOT NULL,
  `jam_keluar` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `parkirs_id_parkir_unique` (`id_parkir`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.parkirs: ~11 rows (approximately)
INSERT INTO `parkirs` (`id`, `id_parkir`, `gambar`, `nomor_plat`, `jenis_kendaraan`, `nama_pemilik`, `jam_masuk`, `jam_keluar`, `created_at`, `updated_at`) VALUES
	(1, 'PK-001', 'gambar1.jpg', 'B 1234 CD', 'Mobil', 'Budi Santoso', '2026-12-14 07:15:00', NULL, '2026-12-16 06:13:56', '2026-12-16 06:13:56'),
	(2, 'PK-002', 'gambar2.jpg', 'B 5678 EF', 'Motor', 'Siti Aminah', '2026-12-14 07:40:00', '2026-12-14 11:20:00', '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(3, 'PK-003', 'gambar3.jpg', 'A 9012 GH', 'Truk', 'Agus Prasetyo', '2026-12-14 06:30:00', NULL, '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(4, 'PK-004', 'gambar4.jpg', 'D 3456 IJ', 'Bus', 'Dewi Lestari', '2026-12-13 15:00:00', '2026-12-13 18:45:00', '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(5, 'PK-005', 'gambar5.jpg', 'F 7890 KL', 'Motor', 'Rudi Hartono', '2026-12-14 08:10:00', NULL, '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(6, 'PK-006', 'gambar7.jpg', 'B 2211 XY', 'Mobil', 'Putri Maharani', '2026-12-14 09:10:00', '2026-12-14 13:30:00', '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(7, 'PK-007', 'gambar6.jpg', 'T 1357 OP', 'Motor', 'Hendra Wijaya', '2026-12-14 10:25:00', NULL, '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(8, 'PK-008', 'gambar8.jpg', 'B 8642 QR', 'Mobil', 'Nurul Hidayah', '2026-12-13 12:00:00', '2026-12-13 16:10:00', '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(9, 'PK-009', 'gambar9.jpg', 'E 9753 ST', 'Truk', 'Fajar Nugroho', '2026-12-14 09:50:00', NULL, '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(10, 'PK-010', 'gambar10.jpg', 'A 2468 UV', 'Motor', 'Lina Marlina', '2026-12-13 14:30:00', '2026-12-13 17:55:00', '2026-12-16 06:13:57', '2026-12-16 06:13:57'),
	(12, 'PK-011', 'parkir_1797428087_zxzCA.jpg', 'B 2222 Z', 'Mobil', 'Bryan Connor', '2025-12-09 11:11:00', NULL, '2026-12-16 06:34:47', '2026-12-16 06:34:47');

-- Dumping structure for table db_uas_251011700210.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_uas_251011700210.sessions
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

-- Dumping data for table db_uas_251011700210.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('eDCFl73Gy7269DBTB8gzH9s8GkTY43QAuWvIOlDu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJpbFg5VnltNXU0Rlhwekl3OG1lNEV5R29qOFlOWkRZT21pTEZPaWEzIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifX0=', 1797429408);

-- Dumping structure for table db_uas_251011700210.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_uas_251011700210.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin', 'admin@example.com', NULL, '$2y$12$zreQj5hIbvwxxh4Ml.uHqeEO7CuSXYS0M973mOwTlfGvKGnGFTsSW', NULL, '2026-12-16 06:13:56', '2026-12-16 06:13:56');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
