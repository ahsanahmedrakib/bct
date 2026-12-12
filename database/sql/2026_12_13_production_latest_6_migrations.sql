-- =============================================================================
-- BCT - PRODUCTION SQL for the 6 latest migrations
-- For cPanel / phpMyAdmin (no terminal required)
--
-- Covers:
--   2026_12_12_100000_add_description_to_projects_table
--   2026_12_12_100001_create_services_table
--   2026_12_12_100002_create_case_studies_table
--   2026_12_13_000000_add_slugs_to_categories_projects_case_studies
--   2026_12_13_000001_create_project_categories_table
--   2026_12_13_000002_create_project_items_table
--
-- SAFETY
--   * BACK UP THE DATABASE FIRST (phpMyAdmin > Export).
--   * Nothing here is destructive: no DROP TABLE, no DELETE, no TRUNCATE.
--   * All new columns are NULLable, all new tables are separate.
--   * The query is re-runnable: columns/indexes/tables/migration rows are
--     guarded, and slugs are only generated for rows that have none.
--   * Requires MySQL 8.0+ or MariaDB 10.2+ (uses REGEXP_REPLACE / ROW_NUMBER).
--     If SELECT VERSION() shows something older, stop and ask for the
--     MySQL 5.7-compatible version.
-- =============================================================================

-- -----------------------------------------------------------------------------
-- PRE-FLIGHT CHECK (optional, run these first)
-- If this returns any rows, those migrations were already applied. The script
-- below is guarded and safe, but tell me what is already there before running.
-- -----------------------------------------------------------------------------
-- SELECT `migration` FROM `migrations`
--  WHERE `migration` IN (
--    '2026_12_12_100000_add_description_to_projects_table',
--    '2026_12_12_100001_create_services_table',
--    '2026_12_12_100002_create_case_studies_table',
--    '2026_12_13_000000_add_slugs_to_categories_projects_case_studies',
--    '2026_12_13_000001_create_project_categories_table',
--    '2026_12_13_000002_create_project_items_table'
--  );


-- =============================================================================
-- 1) projects.description
-- =============================================================================
SET @has_col := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'projects'
       AND COLUMN_NAME = 'description'
);
SET @sql := IF(@has_col = 0,
    'ALTER TABLE `projects` ADD COLUMN `description` LONGTEXT NULL AFTER `url`',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;


-- =============================================================================
-- 2) services table
-- =============================================================================
CREATE TABLE IF NOT EXISTS `services` (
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


-- =============================================================================
-- 3) case_studies table
-- =============================================================================
CREATE TABLE IF NOT EXISTS `case_studies` (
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


-- =============================================================================
-- 4) Add nullable `slug` columns (guarded)
-- =============================================================================
SET @has_col := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'slug');
SET @sql := IF(@has_col = 0,
    'ALTER TABLE `categories` ADD COLUMN `slug` VARCHAR(255) NULL AFTER `name`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND COLUMN_NAME = 'slug');
SET @sql := IF(@has_col = 0,
    'ALTER TABLE `projects` ADD COLUMN `slug` VARCHAR(255) NULL AFTER `title`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_col := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'case_studies' AND COLUMN_NAME = 'slug');
SET @sql := IF(@has_col = 0,
    'ALTER TABLE `case_studies` ADD COLUMN `slug` VARCHAR(255) NULL AFTER `title`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;


-- =============================================================================
-- 5) Backfill slugs (only rows that do not have one yet)
--    Mirrors Str::slug() + automatic "-2", "-3" de-duplication.
-- =============================================================================
UPDATE `categories` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   LEFT(COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`name`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'category'
                   ), 200) AS base
            FROM `categories`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug
WHERE c.`slug` IS NULL OR c.`slug` = '';

UPDATE `projects` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   LEFT(COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`title`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'project'
                   ), 200) AS base
            FROM `projects`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug
WHERE c.`slug` IS NULL OR c.`slug` = '';

UPDATE `case_studies` c
JOIN (
    SELECT id,
           CASE WHEN rn = 1 THEN base ELSE CONCAT(base, '-', rn) END AS new_slug
    FROM (
        SELECT id, base,
               ROW_NUMBER() OVER (PARTITION BY base ORDER BY id) AS rn
        FROM (
            SELECT id,
                   LEFT(COALESCE(
                       NULLIF(TRIM(BOTH '-' FROM LOWER(REGEXP_REPLACE(`title`, '[^a-zA-Z0-9]+', '-'))), ''),
                       'case-study'
                   ), 200) AS base
            FROM `case_studies`
        ) t0
    ) t1
) s ON s.id = c.id
SET c.`slug` = s.new_slug
WHERE c.`slug` IS NULL OR c.`slug` = '';

-- Safety net: if a generated slug collides with an existing/other slug, make
-- the duplicate unique by appending "--<id>" (Str::slug never produces "--",
-- so these can never clash with normal slugs). The lowest id keeps its slug.
UPDATE `categories` c
JOIN (
    SELECT `slug`, MIN(`id`) AS keep_id
    FROM `categories`
    WHERE `slug` IS NOT NULL
    GROUP BY `slug`
    HAVING COUNT(*) > 1
) d ON d.`slug` = c.`slug`
SET c.`slug` = CONCAT(LEFT(c.`slug`, 230), '--', c.`id`)
WHERE c.`id` <> d.`keep_id`;

UPDATE `projects` c
JOIN (
    SELECT `slug`, MIN(`id`) AS keep_id
    FROM `projects`
    WHERE `slug` IS NOT NULL
    GROUP BY `slug`
    HAVING COUNT(*) > 1
) d ON d.`slug` = c.`slug`
SET c.`slug` = CONCAT(LEFT(c.`slug`, 230), '--', c.`id`)
WHERE c.`id` <> d.`keep_id`;

UPDATE `case_studies` c
JOIN (
    SELECT `slug`, MIN(`id`) AS keep_id
    FROM `case_studies`
    WHERE `slug` IS NOT NULL
    GROUP BY `slug`
    HAVING COUNT(*) > 1
) d ON d.`slug` = c.`slug`
SET c.`slug` = CONCAT(LEFT(c.`slug`, 230), '--', c.`id`)
WHERE c.`id` <> d.`keep_id`;


-- =============================================================================
-- 6) Enforce slug uniqueness (guarded)
-- =============================================================================
SET @has_idx := (SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND INDEX_NAME = 'categories_slug_unique');
SET @sql := IF(@has_idx = 0,
    'ALTER TABLE `categories` ADD UNIQUE INDEX `categories_slug_unique` (`slug`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_idx := (SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'projects' AND INDEX_NAME = 'projects_slug_unique');
SET @sql := IF(@has_idx = 0,
    'ALTER TABLE `projects` ADD UNIQUE INDEX `projects_slug_unique` (`slug`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_idx := (SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'case_studies' AND INDEX_NAME = 'case_studies_slug_unique');
SET @sql := IF(@has_idx = 0,
    'ALTER TABLE `case_studies` ADD UNIQUE INDEX `case_studies_slug_unique` (`slug`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;


-- =============================================================================
-- 7) Separate Projects system (new tables only)
-- =============================================================================
CREATE TABLE IF NOT EXISTS `project_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `project_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_category_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) NULL,
    `description` LONGTEXT NULL,
    `url` VARCHAR(255) NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `project_items_slug_unique` (`slug`),
    KEY `project_items_project_category_id_foreign` (`project_category_id`),
    CONSTRAINT `project_items_project_category_id_foreign`
        FOREIGN KEY (`project_category_id`) REFERENCES `project_categories` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- 8) OPTIONAL seed content (mirrors the local seeders).
--    Remove/comment this whole section if you prefer an empty site and plan
--    to add all content from the admin panel.
--    Uses LEFT JOIN ... WHERE id IS NULL, so it never duplicates existing rows
--    and never overwrites anything.
-- =============================================================================

-- 8a) Services -----------------------------------------------------------------
INSERT INTO `services`
    (`title`, `description`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT s.`title`, s.`description`, s.`image`, s.`icon`, 1, s.`sort_order`, NOW(), NOW()
FROM (
    SELECT 'IT Strategy & Planning' AS `title`,
           'Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap for technology adoption and growth.' AS `description`,
           '/images/pages/services/sv-1.jpg' AS `image`,
           'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z' AS `icon`,
           1 AS `sort_order`
    UNION ALL SELECT 'Web Development',
           'Designing and building fast, secure, and scalable websites tailored to your brand and business goals.',
           '/images/pages/services/sv-2.jpg',
           'M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z', 2
    UNION ALL SELECT 'Cloud Consulting',
           'Planning, migrating, and optimising your infrastructure on the cloud for performance and cost efficiency.',
           '/images/pages/services/sv-3.jpg',
           'M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z', 3
    UNION ALL SELECT 'Machine Learning',
           'Building AI-driven models and intelligent automation to extract insights and drive smarter decisions.',
           '/images/pages/services/sv-4.jpg',
           'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z', 4
    UNION ALL SELECT 'House Renovation',
           'Complete planning and execution of renovation projects with expert management and quality delivery.',
           '/images/pages/services/sv-5.jpg',
           'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', 5
    UNION ALL SELECT 'Material Supply',
           'Reliable supply of high-quality materials to keep your projects on schedule and within budget.',
           '/images/pages/services/sv-6.jpg',
           'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z', 6
    UNION ALL SELECT 'General Contracting',
           'End-to-end management of construction and delivery projects from concept to completion.',
           '/images/pages/services/sv-7.jpg',
           'M11.42 15.17l-5.1-5.1m0 0L11.42 4.97m-5.1 5.1H21M3 3h.01M3 21h.01', 7
    UNION ALL SELECT 'Architecture Design',
           'Creative, functional architectural designs that bring your vision to life with precision and style.',
           '/images/pages/services/sv-8.jpg',
           'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21', 8
) s
LEFT JOIN `services` x ON x.`title` = s.`title`
WHERE x.`id` IS NULL;

-- 8b) Case-study categories ----------------------------------------------------
INSERT INTO `categories` (`name`, `slug`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT s.`name`, s.`slug`, 'case-study', 1, s.`sort_order`, NOW(), NOW()
FROM (
    SELECT 'Development' AS `name`, 'development' AS `slug`, 1 AS `sort_order`
    UNION ALL SELECT 'Woo Commerce', 'woo-commerce', 2
    UNION ALL SELECT 'CRM Solutions', 'crm-solutions', 3
    UNION ALL SELECT 'Web Design', 'web-design', 4
    UNION ALL SELECT 'IT Support', 'it-support', 5
) s
LEFT JOIN `categories` x ON x.`name` = s.`name` AND x.`type` = 'case-study'
WHERE x.`id` IS NULL;

-- 8c) Case studies -------------------------------------------------------------
INSERT INTO `case_studies`
    (`title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT s.`title`, s.`slug`, c.`id`, s.`image`, s.`description`, NULL, 1, s.`sort_order`, NOW(), NOW()
FROM (
    SELECT 'Custom Web Platform' AS `title`, 'custom-web-platform' AS `slug`,
           'Development' AS `category_name`, '/images/pages/case-study/case_4_1.jpg' AS `image`,
           '<p>We designed and built a custom web platform for a growing business that had outgrown its off-the-shelf tools. The new platform centralises operations, automates repetitive workflows and gives the team a single source of truth.</p><p>Built with a modern, scalable stack, the platform is fast, secure and ready to grow with the company.</p>' AS `description`,
           1 AS `sort_order`
    UNION ALL SELECT 'E-Commerce Store Build', 'e-commerce-store-build', 'Woo Commerce', '/images/pages/case-study/case_4_2.jpg',
           '<p>A complete WooCommerce store build for a retail brand, covering product catalogue setup, secure checkout, payment gateways and shipping integration.</p><p>The result is a conversion-focused storefront that is easy for the client to manage and simple for customers to shop on any device.</p>', 2
    UNION ALL SELECT 'Sales CRM Integration', 'sales-crm-integration', 'CRM Solutions', '/images/pages/case-study/case_4_3.jpg',
           '<p>We integrated a sales CRM with the client''s existing website and communication tools, giving the sales team a clear view of every lead and customer interaction.</p><p>Automated follow-ups and centralised data helped reduce manual work and improved the speed of the sales pipeline.</p>', 3
    UNION ALL SELECT 'Corporate Website Redesign', 'corporate-website-redesign', 'Web Design', '/images/pages/case-study/case_4_4.jpg',
           '<p>A full redesign of a corporate website with a focus on clarity, performance and a modern brand presence. The new design makes key information easier to find for visitors and prospects.</p><p>Responsive layouts and a cleaner content structure deliver a consistent experience across desktop and mobile.</p>', 4
    UNION ALL SELECT 'Managed IT Support', 'managed-it-support', 'IT Support', '/images/pages/case-study/case_4_5.jpg',
           '<p>An ongoing managed IT support engagement covering monitoring, maintenance and helpdesk assistance for a growing team.</p><p>Proactive maintenance and quick response times keep the client''s systems reliable and their people productive.</p>', 5
    UNION ALL SELECT 'Mobile App Development', 'mobile-app-development', 'Development', '/images/pages/case-study/case_4_6.jpg',
           '<p>We developed a mobile application that puts the client''s services directly in their customers'' hands, with a smooth, intuitive experience on both iOS and Android.</p><p>The app includes secure accounts, push notifications and a clean interface designed for everyday use.</p>', 6
    UNION ALL SELECT 'Brand Landing Page', 'brand-landing-page', 'Web Design', '/images/pages/case-study/case_4_7.jpg',
           '<p>A high-impact landing page built to launch a new brand campaign. Clear messaging, strong visuals and focused calls to action guide visitors toward conversion.</p><p>The page is lightweight, fast to load and optimised for both desktop and mobile visitors.</p>', 7
) s
JOIN `categories` c ON c.`name` = s.`category_name` AND c.`type` = 'case-study'
LEFT JOIN `case_studies` x ON x.`title` = s.`title`
WHERE x.`id` IS NULL;

-- 8d) Project categories -------------------------------------------------------
INSERT INTO `project_categories` (`title`, `slug`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT s.`title`, s.`slug`, s.`image`, 1, s.`sort_order`, NOW(), NOW()
FROM (
    SELECT 'Business Websites' AS `title`, 'business-websites' AS `slug`, '/images/pages/projects/project-inner1.jpg' AS `image`, 1 AS `sort_order`
    UNION ALL SELECT 'E-Commerce', 'e-commerce', '/images/pages/projects/project-inner2.jpg', 2
    UNION ALL SELECT 'Corporate Branding', 'corporate-branding', '/images/pages/projects/project-inner3.jpg', 3
    UNION ALL SELECT 'Web Applications', 'web-applications', '/images/pages/projects/project-inner4.jpg', 4
) s
LEFT JOIN `project_categories` x ON x.`slug` = s.`slug`
WHERE x.`id` IS NULL;

-- 8e) Project items ------------------------------------------------------------
INSERT INTO `project_items`
    (`project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT c.`id`, s.`title`, s.`slug`, s.`image`, s.`description`, NULL, 1, s.`sort_order`, NOW(), NOW()
FROM (
    SELECT 'business-websites' AS `category_slug`, 'Corporate Presence Platform' AS `title`, 'corporate-presence-platform' AS `slug`,
           '/images/pages/projects/project-inner1.jpg' AS `image`,
           'A fast, responsive corporate website built to showcase services, build trust and generate qualified leads.' AS `description`,
           1 AS `sort_order`
    UNION ALL SELECT 'business-websites', 'Company Profile Redesign', 'company-profile-redesign', '/images/pages/projects/project-inner2.jpg',
           'A complete redesign focused on clarity, modern visuals and a smooth browsing experience across devices.', 2
    UNION ALL SELECT 'e-commerce', 'Online Store Launch', 'online-store-launch', '/images/pages/projects/project-inner3.jpg',
           'A conversion-focused storefront with secure checkout, product management and order tracking.', 3
    UNION ALL SELECT 'e-commerce', 'Multi-Vendor Marketplace', 'multi-vendor-marketplace', '/images/pages/projects/project-inner4.jpg',
           'A scalable marketplace connecting vendors and buyers with dashboards, payments and reporting.', 4
    UNION ALL SELECT 'corporate-branding', 'Brand Identity System', 'brand-identity-system', '/images/pages/projects/project-inner5.jpg',
           'Logo, colour palette, typography and guidelines crafted to give the brand a consistent, professional look.', 5
    UNION ALL SELECT 'corporate-branding', 'Marketing Collateral Suite', 'marketing-collateral-suite', '/images/pages/projects/project-inner6.jpg',
           'Business cards, brochures and social templates designed to extend the brand across every touchpoint.', 6
    UNION ALL SELECT 'web-applications', 'Custom Admin Dashboard', 'custom-admin-dashboard', '/images/pages/projects/project-inner7.jpg',
           'An internal dashboard that streamlines operations with real-time data, roles and reporting tools.', 7
    UNION ALL SELECT 'web-applications', 'Service Booking Portal', 'service-booking-portal', '/images/pages/projects/project-inner8.jpg',
           'A booking portal with scheduling, notifications and a clean client-facing experience.', 8
) s
JOIN `project_categories` c ON c.`slug` = s.`category_slug`
LEFT JOIN `project_items` x ON x.`slug` = s.`slug`
WHERE x.`id` IS NULL;


-- =============================================================================
-- 9) Record the 6 migrations so Laravel will not try to run them again.
--    Guarded so re-running this script does not add duplicate rows.
-- =============================================================================
SET @batch := (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT m.`migration`, @batch
FROM (
    SELECT '2026_12_12_100000_add_description_to_projects_table' AS `migration`
    UNION ALL SELECT '2026_12_12_100001_create_services_table'
    UNION ALL SELECT '2026_12_12_100002_create_case_studies_table'
    UNION ALL SELECT '2026_12_13_000000_add_slugs_to_categories_projects_case_studies'
    UNION ALL SELECT '2026_12_13_000001_create_project_categories_table'
    UNION ALL SELECT '2026_12_13_000002_create_project_items_table'
) m
LEFT JOIN `migrations` x ON x.`migration` = m.`migration`
WHERE x.`id` IS NULL;


-- =============================================================================
-- DONE.
--
-- NOTE: `2026_12_12_000000_add_role_to_admins_table` is older than these 6 and
-- is NOT included. If your live `admins` table does not have a `role` column
-- yet, run this separately:
--
--   ALTER TABLE `admins` ADD COLUMN `role` ENUM('superadmin','admin') NOT NULL DEFAULT 'admin' AFTER `email`;
--   UPDATE `admins` SET `role` = 'superadmin' WHERE `id` = (SELECT `id` FROM (SELECT MIN(`id`) AS `id` FROM `admins`) t);
--   SET @b := (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);
--   INSERT INTO `migrations` (`migration`, `batch`)
--   SELECT '2026_12_12_000000_add_role_to_admins_table', @b
--   WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_12_000000_add_role_to_admins_table');
-- =============================================================================
