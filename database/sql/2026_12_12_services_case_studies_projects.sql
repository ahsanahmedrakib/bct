-- ============================================================================
-- BCT - migrations for 2026-12-12
-- Run this in phpMyAdmin on the live cPanel server (no terminal needed).
--
-- Covers:
--   2026_12_12_100000_add_description_to_projects_table
--   2026_12_12_100001_create_services_table
--   2026_12_12_100002_create_case_studies_table
-- ============================================================================

-- 1) projects: rich text description -----------------------------------------
ALTER TABLE `projects`
    ADD COLUMN `description` LONGTEXT NULL AFTER `url`;

-- 2) services ----------------------------------------------------------------
CREATE TABLE `services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `image` VARCHAR(255) NULL,
    `icon` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) case_studies ------------------------------------------------------------
CREATE TABLE `case_studies` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `image` VARCHAR(255) NULL,
    `description` LONGTEXT NULL,
    `link` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `case_studies_category_id_foreign` (`category_id`),
    CONSTRAINT `case_studies_category_id_foreign` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) Mark the migrations as run so Laravel does not try to re-run them --------
SET @next_batch = (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_12_12_100000_add_description_to_projects_table', @next_batch),
    ('2026_12_12_100001_create_services_table', @next_batch),
    ('2026_12_12_100002_create_case_studies_table', @next_batch);

-- ============================================================================
-- Done. Content can now be added from the admin panel:
--   - Services:        Content > Services
--   - Case Studies:    Content > Case Study Category (create a category first),
--                      then Content > Case Studies
--   - Projects:        WEB > Portfolio Category (create a category first),
--                      then WEB > Portfolio (add a rich text description)
-- The public pages keep showing the built-in default content until real
-- entries are added.
-- ============================================================================
