-- BCT live (cPanel / phpMyAdmin): pricing plan categories
-- Equivalent of migration 2026_12_17_000002_add_category_id_to_pricing_plans_table.
-- Run this once in phpMyAdmin on the live server.
-- The INSERT into `migrations` at the end stops Laravel re-running the
-- migration later ("migrate" cannot be run on cPanel).
-- Existing plans keep category_id = NULL (shown under "All" on /internet).

-- Add category_id column if it does not exist yet
SET @hasCategoryId := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pricing_plans'
      AND COLUMN_NAME = 'category_id'
);

SET @sql := IF(@hasCategoryId = 0,
    'ALTER TABLE `pricing_plans` ADD COLUMN `category_id` BIGINT UNSIGNED NULL AFTER `id`',
    'SELECT ''category_id already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add the foreign key to `categories` if it does not exist yet
SET @hasFk := (
    SELECT COUNT(*)
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pricing_plans'
      AND COLUMN_NAME = 'category_id'
      AND REFERENCED_TABLE_NAME = 'categories'
);

SET @sql := IF(@hasFk = 0,
    'ALTER TABLE `pricing_plans` ADD CONSTRAINT `pricing_plans_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL',
    'SELECT ''pricing_plans_category_id_foreign already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Mark the migration as run (next batch number)
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_17_000002_add_category_id_to_pricing_plans_table',
       COALESCE((SELECT MAX(`batch`) FROM `migrations`), 0) + 1;
