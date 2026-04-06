-- --------------------------------------------------------
-- Máy chủ:                      127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Phiên bản:           12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table eduassign.assignments
DROP TABLE IF EXISTS `assignments`;
CREATE TABLE IF NOT EXISTS `assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deadline` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_course_id_foreign` (`course_id`),
  CONSTRAINT `assignments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.assignments: ~3 rows (approximately)
INSERT INTO `assignments` (`id`, `course_id`, `title`, `description`, `deadline`, `created_at`, `updated_at`) VALUES
	(12, 8, 'bài test 1', 'sđá', '2026-04-06 11:53:00', '2026-04-05 21:54:01', '2026-04-05 21:54:01');

-- Dumping structure for table eduassign.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.cache: ~0 rows (approximately)

-- Dumping structure for table eduassign.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.cache_locks: ~0 rows (approximately)

-- Dumping structure for table eduassign.courses
DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `courses_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `courses_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.courses: ~1 rows (approximately)
INSERT INTO `courses` (`id`, `teacher_id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	(8, 1, 'lớp học 2', NULL, '2026-04-05 21:53:39', '2026-04-05 21:53:39');

-- Dumping structure for table eduassign.course_user
DROP TABLE IF EXISTS `course_user`;
CREATE TABLE IF NOT EXISTS `course_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_user_course_id_foreign` (`course_id`),
  KEY `course_user_user_id_foreign` (`user_id`),
  CONSTRAINT `course_user_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.course_user: ~1 rows (approximately)
INSERT INTO `course_user` (`id`, `course_id`, `user_id`, `created_at`, `updated_at`) VALUES
	(5, 8, 2, '2026-04-05 21:54:06', '2026-04-05 21:54:06');

-- Dumping structure for table eduassign.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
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

-- Dumping data for table eduassign.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table eduassign.jobs
DROP TABLE IF EXISTS `jobs`;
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

-- Dumping data for table eduassign.jobs: ~0 rows (approximately)

-- Dumping structure for table eduassign.job_batches
DROP TABLE IF EXISTS `job_batches`;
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

-- Dumping data for table eduassign.job_batches: ~0 rows (approximately)

-- Dumping structure for table eduassign.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.migrations: ~1 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_04_03_044326_create_courses_table', 1),
	(5, '2026_04_03_044332_create_course_user_table', 1),
	(6, '2026_04_03_044347_create_assignments_table', 1),
	(7, '2026_04_03_044401_create_submissions_table', 1),
	(8, '2026_04_03_071549_add_file_name_to_submissions_table', 1),
	(9, '2026_04_05_113320_create_notifications_table', 2);

-- Dumping structure for table eduassign.notifications
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.notifications: ~7 rows (approximately)
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
	('21d91924-e16f-4899-b558-8572ad7d821d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{"title":"B\\u00e0i n\\u1ed9p m\\u1edbi","message":"H\\u1ecdc Vi\\u00ean Test v\\u1eeba n\\u1ed9p b\\u00e0i cho thi\\u1ebft k\\u1ebf giao di\\u1ec7n web","url":"http:\\/\\/127.0.0.1:8000\\/teacher\\/assignments\\/11"}', NULL, '2026-04-05 21:38:23', '2026-04-05 21:38:23'),
	('23db9dac-3b2b-411d-8434-80acf32ba07a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: test4","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp test1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/9"}', NULL, '2026-04-05 12:10:40', '2026-04-05 12:10:40'),
	('2502c6b3-5206-4fad-bcee-8905b09573b8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"\\u0110\\u00e3 c\\u00f3 \\u0111i\\u1ec3m","message":"B\\u00e0i t\\u1eadp b\\u00e0i test 1 c\\u1ee7a b\\u1ea1n \\u0111\\u00e3 \\u0111\\u01b0\\u1ee3c ch\\u1ea5m \\u0111i\\u1ec3m.","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/12"}', NULL, '2026-04-05 21:55:20', '2026-04-05 21:55:20'),
	('33b08a73-cb6b-4a00-8e56-4b661e352619', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: thi\\u1ebft k\\u1ebf giao di\\u1ec7n web","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp l\\u1edbp h\\u1ecdc 1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/11"}', NULL, '2026-04-05 21:36:56', '2026-04-05 21:36:56'),
	('429daf6f-1679-460a-aa74-6aa2c8742d14', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{"title":"B\\u00e0i n\\u1ed9p m\\u1edbi","message":"H\\u1ecdc Vi\\u00ean Test v\\u1eeba n\\u1ed9p b\\u00e0i cho b\\u00e0i test 1","url":"http:\\/\\/127.0.0.1:8000\\/teacher\\/assignments\\/12"}', NULL, '2026-04-05 21:54:38', '2026-04-05 21:54:38'),
	('5022c306-c359-4e58-b2ae-818fdce7f708', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: test5d","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp test1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/10"}', NULL, '2026-04-05 12:35:06', '2026-04-05 12:35:06'),
	('5e14a9c1-d33f-44bc-97b5-3fc6ac986ebf', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp: test2","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/2"}', NULL, '2026-04-05 04:46:36', '2026-04-05 04:46:36'),
	('6c4d84c9-69b4-4507-958b-5eda70c4c6f3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: test 2","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp test1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/7"}', NULL, '2026-04-05 06:18:03', '2026-04-05 06:18:03'),
	('7f1ae8b7-ee2d-46db-bc80-2d74bf91a854', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp: test2","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/3"}', NULL, '2026-04-05 04:46:36', '2026-04-05 04:46:36'),
	('a34c7911-400d-43c8-aea3-ceb66c38fb18', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{"title":"B\\u00e0i n\\u1ed9p m\\u1edbi","message":"H\\u1ecdc Vi\\u00ean Test v\\u1eeba n\\u1ed9p b\\u00e0i cho test5d","url":"http:\\/\\/127.0.0.1:8000\\/teacher\\/assignments\\/10"}', NULL, '2026-04-05 12:36:23', '2026-04-05 12:36:23'),
	('bb55929c-52c1-4a8d-a06d-110bb0b08f8c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"\\u0110\\u00e3 c\\u00f3 \\u0111i\\u1ec3m","message":"B\\u00e0i t\\u1eadp test c\\u1ee7a b\\u1ea1n \\u0111\\u00e3 \\u0111\\u01b0\\u1ee3c ch\\u1ea5m \\u0111i\\u1ec3m.","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/6"}', NULL, '2026-04-05 06:09:05', '2026-04-05 06:09:05'),
	('bb6e8465-f7af-4540-bf6f-1b970a8361df', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{"title":"B\\u00e0i n\\u1ed9p m\\u1edbi","message":"H\\u1ecdc Vi\\u00ean Test v\\u1eeba n\\u1ed9p b\\u00e0i cho test3","url":"http:\\/\\/127.0.0.1:8000\\/teacher\\/assignments\\/4"}', NULL, '2026-04-05 04:50:48', '2026-04-05 04:50:48'),
	('d5931644-82b1-4771-9e02-5c0ae9803bf0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"\\u0110\\u00e3 c\\u00f3 \\u0111i\\u1ec3m","message":"B\\u00e0i t\\u1eadp thi\\u1ebft k\\u1ebf giao di\\u1ec7n web c\\u1ee7a b\\u1ea1n \\u0111\\u00e3 \\u0111\\u01b0\\u1ee3c ch\\u1ea5m \\u0111i\\u1ec3m.","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/11"}', NULL, '2026-04-05 21:39:35', '2026-04-05 21:39:35'),
	('e0e7f053-d016-4b98-a7c6-6ec77e668e3e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{"title":"B\\u00e0i n\\u1ed9p m\\u1edbi","message":"H\\u1ecdc Vi\\u00ean Test v\\u1eeba n\\u1ed9p b\\u00e0i cho test","url":"http:\\/\\/127.0.0.1:8000\\/teacher\\/assignments\\/6"}', NULL, '2026-04-05 06:08:26', '2026-04-05 06:08:26'),
	('e0eb7895-f6ae-42ce-91c8-9f5f4843aac8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: test4","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp test1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/8"}', NULL, '2026-04-05 12:10:38', '2026-04-05 12:10:38'),
	('e47ee523-6fa3-4e92-9c74-8da0e56033de', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 2, '{"title":"B\\u00e0i t\\u1eadp m\\u1edbi: test3","message":"Gi\\u00e1o vi\\u00ean v\\u1eeba giao b\\u00e0i t\\u1eadp m\\u1edbi trong l\\u1edbp test 1","url":"http:\\/\\/127.0.0.1:8000\\/student\\/assignments\\/4"}', NULL, '2026-04-05 04:50:10', '2026-04-05 04:50:10');

-- Dumping structure for table eduassign.sessions
DROP TABLE IF EXISTS `sessions`;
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

-- Dumping data for table eduassign.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('3vn5zjaxRYjb7wP6GpsLKukmr5BtErYUUWU7Kw4J', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJoUUtXNU1oMmQzeU8wTWpIZTJYWXFNWlBmYVo3U2l1WHJneGs3VEppIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1775450123),
	('ThF1sqVwyPo12PGtGifdWPkHiBGEDKL734mPcsKq', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJVOWsxQWVSNTRuYzRUWVMzMFRMVVdITE42MExKc2dqR2xiYkNtS3NoIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3RlYWNoZXJcL2NvdXJzZXMiLCJyb3V0ZSI6InRlYWNoZXIuY291cnNlcy5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1775451549);

-- Dumping structure for table eduassign.submissions
DROP TABLE IF EXISTS `submissions`;
CREATE TABLE IF NOT EXISTS `submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` bigint unsigned NOT NULL,
  `student_id` bigint unsigned NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `submissions_assignment_id_foreign` (`assignment_id`),
  KEY `submissions_student_id_foreign` (`student_id`),
  CONSTRAINT `submissions_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.submissions: ~1 rows (approximately)
INSERT INTO `submissions` (`id`, `assignment_id`, `student_id`, `file_path`, `file_name`, `submitted_at`, `grade`, `feedback`, `created_at`, `updated_at`) VALUES
	(7, 12, 2, 'submissions/2_1775451278_hokiet.docx', 'hokiet.docx', '2026-04-05 21:54:38', 8.00, 'dsagfagaG', '2026-04-05 21:54:38', '2026-04-05 21:55:20');

-- Dumping structure for table eduassign.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','teacher','student') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table eduassign.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Giảng Viên Test', 'teacher@gmail.com', NULL, '$2y$12$ZMsCDEW/SIfU87AeyXKIpOxXObi.Xhvos2Z1ypWHakthvq5jptlVa', 'teacher', NULL, '2026-04-05 01:53:49', '2026-04-05 01:53:49'),
	(2, 'Học Viên Test', 'student@gmail.com', NULL, '$2y$12$YWLRB7qVQV8/SXH7gWtXTekxVevqvemyu6UgjSeluPaDf35Xql.Qi', 'student', NULL, '2026-04-05 01:53:50', '2026-04-05 01:53:50'),
	(3, 'Quản Trị Viên', 'admin@gmail.com', NULL, '$2y$12$pLI.otAEbobaEHSkLSUMI.zAlhh5slaYueT7qSwLZ.LA37aMnDAXi', 'admin', NULL, '2026-04-05 01:53:50', '2026-04-05 01:53:50');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
