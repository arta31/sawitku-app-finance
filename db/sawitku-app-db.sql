-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- membuang struktur untuk table sawitku-app-main.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.catatan_keuangans
CREATE TABLE IF NOT EXISTS `catatan_keuangans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `catatan_keuangans_user_id_foreign` (`user_id`),
  CONSTRAINT `catatan_keuangans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.catatan_keuangans: ~2 rows (lebih kurang)
INSERT INTO `catatan_keuangans` (`id`, `user_id`, `tanggal`, `deskripsi`, `jenis`, `nominal`, `bukti`, `created_at`, `updated_at`) VALUES
	(1, 3, '2025-12-11', 'aaaaaaaaaaa', 'pemasukan', 11111111111.00, NULL, '2025-12-11 07:20:37', '2025-12-11 07:20:37'),
	(2, 3, '2025-12-11', 'llllllllllllllll', 'pengeluaran', 333333333333.00, NULL, '2025-12-11 07:20:59', '2025-12-11 07:20:59');

-- membuang struktur untuk table sawitku-app-main.events
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_user_id_foreign` (`user_id`),
  CONSTRAINT `events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.events: ~1 rows (lebih kurang)
INSERT INTO `events` (`id`, `user_id`, `nama_event`, `tanggal`, `lokasi`, `deskripsi`, `kategori`, `status`, `created_at`, `updated_at`) VALUES
	(1, 4, 'sawit kreatif', '2025-12-27', 'Content krieter fesnuk', 'blabalablab', 'umum', 'approved', '2025-12-11 01:49:52', '2025-12-11 01:58:04');

-- membuang struktur untuk table sawitku-app-main.failed_jobs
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

-- Membuang data untuk tabel sawitku-app-main.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.faq
CREATE TABLE IF NOT EXISTS `faq` (
  `faq_id` int unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`faq_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.faq: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.jobs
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

-- Membuang data untuk tabel sawitku-app-main.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.job_batches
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

-- Membuang data untuk tabel sawitku-app-main.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.migrations: ~9 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_10_24_075436_create_table_pelanggan', 1),
	(5, '2025_11_07_073627_create_catatan_keuangans_table', 1),
	(6, '2025_11_29_061603_create_events_table', 1),
	(7, '2025_12_04_042600_create_settings_table', 1),
	(8, '2025_12_09_133845_create_table_faq', 2),
	(9, '2025_12_09_134450_create_personal_access_tokens_table', 2);

-- membuang struktur untuk table sawitku-app-main.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.password_reset_tokens: ~1 rows (lebih kurang)
INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
	('arta24ti@mahasiswa.pcr.ac.id', '$2y$12$Pg2COUd9iB9qW27ZXdjjE.n7nzKjU0cOnIk41pMN68CvbJokq8aZO', '2025-12-11 07:39:10');

-- membuang struktur untuk table sawitku-app-main.pelanggan
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `pelanggan_id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`pelanggan_id`),
  UNIQUE KEY `pelanggan_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.pelanggan: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.personal_access_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table sawitku-app-main.sessions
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

-- Membuang data untuk tabel sawitku-app-main.sessions: ~2 rows (lebih kurang)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('DvN8L3RrJjas98DaruGruN0NuIERKgEK0AwjcX8y', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDRVWnllaERNUFZCRkhhREsxNE4xV3BjRDhtUTc1VnFRSjZZQXRzSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1765464153),
	('e90nEY9GGQZgWpCsS1uHWzMVccwTzhyt2SPpKKWE', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiRjI4SjFjV0M1VHFsYkp6OWx4bGZqQVJZSWJONnhGZFdJaXFZRHRaTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzYwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvb2F1dGhjYWxsYmFjaz9hdXRodXNlcj0wJmNvZGU9NCUyRjBBVFg4N2xNeGJ1ZlhOaDJySWh4ZENLdGpfU2ptUFVaTWcwVFQxRWFucjUyRXJpX082TFpqMjR3Y29BbnN0Rjc0U3N4ZGh3JmhkPW1haGFzaXN3YS5wY3IuYWMuaWQmcHJvbXB0PW5vbmUmc2NvcGU9ZW1haWwlMjBwcm9maWxlJTIwaHR0cHMlM0ElMkYlMkZ3d3cuZ29vZ2xlYXBpcy5jb20lMkZhdXRoJTJGdXNlcmluZm8uZW1haWwlMjBodHRwcyUzQSUyRiUyRnd3dy5nb29nbGVhcGlzLmNvbSUyRmF1dGglMkZ1c2VyaW5mby5wcm9maWxlJTIwb3BlbmlkJnN0YXRlPU1YYWprU3oxMWtCcmUydUFEZlc4QkNuOUpMcmIxaFBSeE9xRDc2VW8iO31zOjU6InN0YXRlIjtzOjQwOiJNWGFqa1N6MTFrQnJlMnVBRGZXOEJDbjlKTHJiMWhQUnhPcUQ3NlVvIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6ODoidXNlcm5hbWUiO3M6MTk6IkFSVEEgTElUQSBTSUhPTUJJTkciO30=', 1765463679);

-- membuang struktur untuk table sawitku-app-main.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SawitKu',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.settings: ~1 rows (lebih kurang)
INSERT INTO `settings` (`id`, `app_name`, `logo`, `created_at`, `updated_at`) VALUES
	(1, 'Satwitivo', 'settings/tE2OXWqc9IVPw23ncLisckMjbNQrBLZuN6xoOk1Y.jpg', '2025-12-11 00:28:11', '2025-12-11 06:25:30');

-- membuang struktur untuk table sawitku-app-main.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','petani','mitra') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petani',
  `status_akun` enum('aktif','nonaktif','pending','blokir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel sawitku-app-main.users: ~6 rows (lebih kurang)
INSERT INTO `users` (`id`, `name`, `email`, `google_id`, `email_verified_at`, `password`, `role`, `status_akun`, `kontak`, `alamat`, `foto_profil`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Arta', 'lita@saw.id', NULL, NULL, '$2y$12$ncUiYmvwm/l0pDOIwasmm.wOHcrUQSlajCU/Osc8puouSQjJLvDUS', 'admin', 'aktif', NULL, NULL, NULL, NULL, '2025-12-09 06:00:51', '2025-12-09 06:00:51'),
	(2, 'ARTA LITA SIHOMBING', 'arta24ti@mahasiswa.pcr.ac.id', '114917759309193643956', NULL, NULL, 'admin', 'aktif', NULL, NULL, NULL, NULL, '2025-12-09 06:32:01', '2025-12-09 06:32:01'),
	(3, 'petani', 'petani@sawitku.com', NULL, NULL, '$2y$12$pXKAcV8xUq2txUgT0Oe7RulQ.3jXRfS0SvqOUGD3TJDF72vhjxqNG', 'petani', 'aktif', NULL, NULL, NULL, NULL, NULL, '2025-12-11 07:22:03'),
	(4, 'mitra devi', 'mitra@sawitku.com', NULL, NULL, '$2y$12$ddspt3KLqAYSiJSQwbBTh.uKPVTWi5eXQHz4FvncCFsLMOTpFQWL2', 'mitra', 'aktif', NULL, NULL, NULL, NULL, '2025-12-11 01:40:32', '2025-12-11 01:40:32'),
	(5, 'Ferry Irwandi', 'ferry@sawitku.id', NULL, NULL, '$2y$12$nTaJfEAJp8klRG5LLu3y.uQeryrYIy6o3VJRVOUFZYqoBcfXD4NS.', 'petani', 'aktif', NULL, NULL, NULL, NULL, '2025-12-11 06:22:35', '2025-12-11 06:22:35'),
	(6, 'Gilang orkay najwan', 'gilang@sawitku.id', NULL, NULL, '$2y$12$B8ORIz1OdnZhSl54BPLaIuYYIkEMY5bGMdxxAdnMjOWz7h4W8cf/C', 'petani', 'aktif', NULL, NULL, NULL, NULL, '2025-12-11 06:46:39', '2025-12-11 06:46:39');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
