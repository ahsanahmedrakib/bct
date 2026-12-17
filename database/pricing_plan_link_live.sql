-- BCT live (cPanel / phpMyAdmin): pricing plan buy link
-- Equivalent of migration 2026_12_17_000003_add_link_to_pricing_plans_table.
-- Run this once in phpMyAdmin on the live server.
-- The INSERT into `migrations` at the end stops Laravel re-running the
-- migration later ("migrate" cannot be run on cPanel).
-- Existing plans keep link = NULL (Buy button falls back to /contact).

SET @hasLink := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pricing_plans'
      AND COLUMN_NAME = 'link'
);

SET @sql := IF(@hasLink = 0,
    'ALTER TABLE `pricing_plans` ADD COLUMN `link` VARCHAR(255) NULL AFTER `features`',
    'SELECT ''link already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Mark the migration as run (next batch number)
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_17_000003_add_link_to_pricing_plans_table',
       COALESCE((SELECT MAX(`batch`) FROM `migrations`), 0) + 1;
