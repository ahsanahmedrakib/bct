-- BCT live (cPanel / phpMyAdmin): merge hosting plans into domain hosting plans
-- Equivalent of migration 2026_12_18_000000_merge_hosting_plans_into_domain_hosting_plans.
-- Run this once in phpMyAdmin on the live server.
-- The INSERT into `migrations` at the end stops Laravel re-running the
-- migration later ("migrate" cannot be run on cPanel).
--
-- What it does:
--   1. Hosting categories with the same name as a domain category are merged
--      (their plans move to the domain category) so the (type, name) unique
--      index does not reject the type change.
--   2. Categories with type `domain` or `hosting` become `domain-hosting`.
--   3. Every hosting plan is copied into `domain_plans` (nothing is lost).
--   4. `hosting_plans` is dropped.
--   5. `domain_plans` is renamed to `domain_hosting_plans`.

SET @hasHostingPlans := (
    SELECT COUNT(*)
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'hosting_plans'
);

SET @hasHostingCategoryId := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'hosting_plans'
      AND COLUMN_NAME = 'category_id'
);

-- 1. Merge duplicate hosting/domain category names
SET @sql := IF(@hasHostingPlans > 0 AND @hasHostingCategoryId > 0,
    'UPDATE `hosting_plans` hp
     JOIN `categories` hc ON hc.id = hp.category_id AND hc.type = ''hosting''
     JOIN `categories` dc ON dc.name = hc.name AND dc.type = ''domain''
     SET hp.category_id = dc.id',
    'SELECT ''no hosting categories to remap'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql := IF(@hasHostingPlans > 0 AND @hasHostingCategoryId > 0,
    'DELETE hc FROM `categories` hc
     JOIN `categories` dc ON dc.name = hc.name AND dc.type = ''domain''
     WHERE hc.type = ''hosting''',
    'SELECT ''no duplicate hosting categories'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. Unify the category types
UPDATE `categories` SET `type` = 'domain-hosting' WHERE `type` IN ('domain', 'hosting');

-- 3. Copy hosting plans into domain_plans (only if hosting_plans still exists)
SET @sql := IF(@hasHostingPlans > 0,
    CONCAT(
        'INSERT INTO `domain_plans` (`category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) ',
        'SELECT ',
        IF(@hasHostingCategoryId > 0, '`category_id`', 'NULL'),
        ', `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at` FROM `hosting_plans`'
    ),
    'SELECT ''hosting_plans already removed'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 4. Drop the old hosting plans table
SET @sql := IF(@hasHostingPlans > 0,
    'DROP TABLE `hosting_plans`',
    'SELECT ''hosting_plans already removed'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 5. Rename domain_plans to domain_hosting_plans
SET @hasDomainPlans := (
    SELECT COUNT(*)
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'domain_plans'
);

SET @hasDomainHostingPlans := (
    SELECT COUNT(*)
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'domain_hosting_plans'
);

SET @sql := IF(@hasDomainPlans > 0 AND @hasDomainHostingPlans = 0,
    'RENAME TABLE `domain_plans` TO `domain_hosting_plans`',
    'SELECT ''domain_hosting_plans already in place'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Mark the migration as run (next batch number)
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_18_000000_merge_hosting_plans_into_domain_hosting_plans',
       COALESCE((SELECT MAX(`batch`) FROM `migrations`), 0) + 1;
