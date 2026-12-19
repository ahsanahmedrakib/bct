-- Live server (cPanel / phpMyAdmin) SQL equivalent of
-- 2026_12_19_000002_create_ftp_servers_table.php
-- Run this in phpMyAdmin when the migration cannot be run with artisan on the live server.

CREATE TABLE IF NOT EXISTS `ftp_servers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `type` VARCHAR(255) NOT NULL DEFAULT 'ftp',
  `description` VARCHAR(255) NULL,
  `seed` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data (same rows as database/seeders/FtpServerSeeder.php).
-- The NOT EXISTS guard keeps this safe to re-run: a row is only inserted
-- when no server with the same name exists yet.
INSERT INTO `ftp_servers` (`name`, `url`, `type`, `description`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT v.`name`, v.`url`, v.`type`, NULL, 1, v.`sort_order`, NOW(), NOW()
FROM (
  SELECT 'FTP-1' AS `name`, 'http://main.circleftp.net/' AS `url`, 'ftp' AS `type`, 1 AS `sort_order`
  UNION ALL SELECT 'FTP-2', 'http://10.20.30.40/', 'ftp', 2
  UNION ALL SELECT 'FTP-3', 'http://172.16.50.4/', 'ftp', 3
  UNION ALL SELECT 'FTP-4', 'http://172.27.27.84/', 'ftp', 4
  UNION ALL SELECT 'FTP-5', 'http://10.16.100.244/dashboard.php?session=9826', 'ftp', 5
  UNION ALL SELECT 'FTP-6', 'https://movies.discoveryftp.net/', 'ftp', 6
  UNION ALL SELECT 'FTP-7', 'http://10.10.10.3/', 'ftp', 7
  UNION ALL SELECT 'FTP-8', 'http://pollyflix.cineplexbd.net/', 'ftp', 8
  UNION ALL SELECT 'FTP-9', 'http://172.19.178.179/', 'ftp', 9
  UNION ALL SELECT 'FTP-10', 'https://ctgmovies.com/', 'ftp', 10
  UNION ALL SELECT 'FTP-11', 'http://cineplexbd.net/index.php', 'ftp', 11
  UNION ALL SELECT 'FTP-12', 'http://10.100.100.10/', 'ftp', 12
  UNION ALL SELECT 'TV-1', 'http://172.20.5.1/', 'tv', 13
  UNION ALL SELECT 'TV-2', 'http://172.19.178.180/', 'tv', 14
  UNION ALL SELECT 'TV-3', 'http://10.192.0.3/tv/', 'tv', 15
  UNION ALL SELECT 'TV-4', 'http://172.21.22.3/', 'tv', 16
  UNION ALL SELECT 'TV-5', 'http://10.252.253.254/', 'tv', 17
  UNION ALL SELECT 'TV-6', 'http://bdiptv.net/', 'tv', 18
  UNION ALL SELECT 'TV-7', 'http://172.21.22.2/', 'tv', 19
) AS v
WHERE NOT EXISTS (SELECT 1 FROM `ftp_servers` f WHERE f.`name` = v.`name`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_19_000002_create_ftp_servers_table', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`;
