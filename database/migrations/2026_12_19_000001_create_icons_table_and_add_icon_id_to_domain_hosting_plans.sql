-- Live server (cPanel / phpMyAdmin) SQL equivalent of
-- 2026_12_19_000001_create_icons_table_and_add_icon_id_to_domain_hosting_plans.php
-- Run this in phpMyAdmin when the migration cannot be run with artisan on the live server.

CREATE TABLE IF NOT EXISTS `icons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `seed` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `domain_hosting_plans` ADD COLUMN `icon_id` BIGINT UNSIGNED NULL;
ALTER TABLE `domain_hosting_plans`
  ADD CONSTRAINT `domain_hosting_plans_icon_id_foreign`
  FOREIGN KEY (`icon_id`) REFERENCES `icons` (`id`) ON DELETE SET NULL;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_19_000001_create_icons_table_and_add_icon_id_to_domain_hosting_plans', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`;
