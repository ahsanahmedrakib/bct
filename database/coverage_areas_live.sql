-- BCT live (cPanel / phpMyAdmin): internet coverage areas
-- Equivalent of migration 2026_12_17_000004_create_coverage_areas_table.
-- Run this once in phpMyAdmin on the live server.
-- The INSERT into `migrations` at the end stops Laravel re-running the
-- migration later ("migrate" cannot be run on cPanel).

CREATE TABLE IF NOT EXISTS `coverage_areas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `region` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed rows (idempotent)
INSERT INTO `coverage_areas` (`region`, `name`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT 'Dhaka', 'Uttara', 1, 1, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `coverage_areas` WHERE `region` = 'Dhaka' AND `name` = 'Uttara');

INSERT INTO `coverage_areas` (`region`, `name`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT 'Dhaka', 'Mirpur', 1, 2, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `coverage_areas` WHERE `region` = 'Dhaka' AND `name` = 'Mirpur');

INSERT INTO `coverage_areas` (`region`, `name`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT 'Dhaka', 'Dhanmondi', 1, 3, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `coverage_areas` WHERE `region` = 'Dhaka' AND `name` = 'Dhanmondi');

-- Mark the migration as run (next batch number)
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_17_000004_create_coverage_areas_table',
       COALESCE((SELECT MAX(`batch`) FROM `migrations`), 0) + 1;
