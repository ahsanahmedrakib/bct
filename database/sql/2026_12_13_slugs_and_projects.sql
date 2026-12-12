-- =============================================================================
-- BCT - Slugs + separate Projects system
-- For cPanel / phpMyAdmin (no terminal).
--
-- Mirrors these migrations:
--   2026_12_13_000000_add_slugs_to_categories_projects_case_studies
--   2026_12_13_000001_create_project_categories_table
--   2026_12_13_000002_create_project_items_table
--
-- Requirements:
--   * MySQL 8.0+ OR MariaDB 10.2+ (uses REGEXP_REPLACE and ROW_NUMBER()).
--   * Run ONCE. Every statement is additive/idempotent where practical.
--   * BACK UP THE DATABASE before running.
-- =============================================================================

-- -----------------------------------------------------------------------------
-- 1) Add nullable `slug` columns
-- -----------------------------------------------------------------------------
ALTER TABLE `categories`   ADD COLUMN `slug` VARCHAR(255) NULL AFTER `name`;
ALTER TABLE `projects`     ADD COLUMN `slug` VARCHAR(255) NULL AFTER `title`;
ALTER TABLE `case_studies` ADD COLUMN `slug` VARCHAR(255) NULL AFTER `title`;

-- -----------------------------------------------------------------------------
-- 2) Backfill unique, slugified values (mirrors the migration's Str::slug + dedupe)
--    Each block: build base slug, then append -2, -3 ... for duplicates.
-- -----------------------------------------------------------------------------
UPDATE `categories` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`name`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'category'
                   ) AS base
            FROM `categories`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug;

UPDATE `projects` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`title`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'project'
                   ) AS base
            FROM `projects`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug;

UPDATE `case_studies` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`title`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'case-study'
                   ) AS base
            FROM `case_studies`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug;

-- -----------------------------------------------------------------------------
-- 3) Enforce uniqueness
-- -----------------------------------------------------------------------------
ALTER TABLE `categories`   ADD UNIQUE INDEX `categories_slug_unique` (`slug`);
ALTER TABLE `projects`     ADD UNIQUE INDEX `projects_slug_unique` (`slug`);
ALTER TABLE `case_studies` ADD UNIQUE INDEX `case_studies_slug_unique` (`slug`);

-- -----------------------------------------------------------------------------
-- 4) New Projects system (fully separate from Portfolio)
-- -----------------------------------------------------------------------------
CREATE TABLE `project_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `project_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `project_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_category_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) NULL,
    `description` LONGTEXT NULL,
    `url` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `project_items_slug_unique` (`slug`),
    KEY `project_items_project_category_id_foreign` (`project_category_id`),
    CONSTRAINT `project_items_project_category_id_foreign`
        FOREIGN KEY (`project_category_id`) REFERENCES `project_categories` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5) Optional seed content (mirrors ProjectCategorySeeder / ProjectItemSeeder).
--    Safe to skip; delete these statements if you do not want seed data.
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `project_categories` (`title`, `slug`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES
('Business Websites', 'business-websites', '/images/pages/projects/project-inner1.jpg', 1, 1, NOW(), NOW()),
('E-Commerce',        'e-commerce',        '/images/pages/projects/project-inner2.jpg', 1, 2, NOW(), NOW()),
('Corporate Branding','corporate-branding','/images/pages/projects/project-inner3.jpg', 1, 3, NOW(), NOW()),
('Web Applications',  'web-applications',  '/images/pages/projects/project-inner4.jpg', 1, 4, NOW(), NOW());

INSERT IGNORE INTO `project_items`
    (`project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`)
VALUES
((SELECT id FROM `project_categories` WHERE `slug` = 'business-websites'),
 'Corporate Presence Platform', 'corporate-presence-platform', '/images/pages/projects/project-inner1.jpg',
 'A fast, responsive corporate website built to showcase services, build trust and generate qualified leads.', NULL, 1, 1, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'business-websites'),
 'Company Profile Redesign', 'company-profile-redesign', '/images/pages/projects/project-inner2.jpg',
 'A complete redesign focused on clarity, modern visuals and a smooth browsing experience across devices.', NULL, 1, 2, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'e-commerce'),
 'Online Store Launch', 'online-store-launch', '/images/pages/projects/project-inner3.jpg',
 'A conversion-focused storefront with secure checkout, product management and order tracking.', NULL, 1, 3, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'e-commerce'),
 'Multi-Vendor Marketplace', 'multi-vendor-marketplace', '/images/pages/projects/project-inner4.jpg',
 'A scalable marketplace connecting vendors and buyers with dashboards, payments and reporting.', NULL, 1, 4, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'corporate-branding'),
 'Brand Identity System', 'brand-identity-system', '/images/pages/projects/project-inner5.jpg',
 'Logo, colour palette, typography and guidelines crafted to give the brand a consistent, professional look.', NULL, 1, 5, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'corporate-branding'),
 'Marketing Collateral Suite', 'marketing-collateral-suite', '/images/pages/projects/project-inner6.jpg',
 'Business cards, brochures and social templates designed to extend the brand across every touchpoint.', NULL, 1, 6, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'web-applications'),
 'Custom Admin Dashboard', 'custom-admin-dashboard', '/images/pages/projects/project-inner7.jpg',
 'An internal dashboard that streamlines operations with real-time data, roles and reporting tools.', NULL, 1, 7, NOW(), NOW()),
((SELECT id FROM `project_categories` WHERE `slug` = 'web-applications'),
 'Service Booking Portal', 'service-booking-portal', '/images/pages/projects/project-inner8.jpg',
 'A booking portal with scheduling, notifications and a clean client-facing experience.', NULL, 1, 8, NOW(), NOW());

-- -----------------------------------------------------------------------------
-- 6) Record the migrations so Laravel does not try to run them later.
-- -----------------------------------------------------------------------------
SET @batch = (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('2026_12_13_000000_add_slugs_to_categories_projects_case_studies', @batch),
('2026_12_13_000001_create_project_categories_table', @batch),
('2026_12_13_000002_create_project_items_table', @batch);

-- =============================================================================
-- Done.
-- =============================================================================
