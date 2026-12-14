-- BCT production import: last 5 migrations + local seed/dynamic data
-- Import this single file in phpMyAdmin on cPanel.

SET FOREIGN_KEY_CHECKS = 0;

-- 1) 2026_12_14_100000_drop_image_from_project_categories_table
SET @hasImage := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'project_categories' AND COLUMN_NAME = 'image'
);
SET @sql := IF(@hasImage = 0, 'SELECT 1', 'ALTER TABLE `project_categories` DROP COLUMN `image`');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) 2026_12_14_100001_create_project_gallery_images_table
CREATE TABLE IF NOT EXISTS `project_gallery_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_item_id` BIGINT UNSIGNED NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `project_gallery_images_project_item_id_foreign` (`project_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) 2026_12_14_120000_migrate_project_categories_to_categories_table
SET @fkName := (
    SELECT k.CONSTRAINT_NAME
    FROM information_schema.KEY_COLUMN_USAGE k
    INNER JOIN information_schema.TABLE_CONSTRAINTS c
        ON c.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA
       AND c.CONSTRAINT_NAME = k.CONSTRAINT_NAME
       AND c.TABLE_NAME = k.TABLE_NAME
    WHERE k.TABLE_SCHEMA = DATABASE()
      AND k.TABLE_NAME = 'project_items'
      AND k.COLUMN_NAME = 'project_category_id'
      AND c.CONSTRAINT_TYPE = 'FOREIGN KEY'
    LIMIT 1
);
SET @sql := IF(@fkName IS NULL, 'SELECT 1', CONCAT('ALTER TABLE `project_items` DROP FOREIGN KEY `', @fkName, '`'));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @hasOld := (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'project_categories'
);

SET @sql := IF(@hasOld = 0, 'SELECT 1', 'INSERT INTO `categories` (`name`, `slug`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) SELECT pc.`title`, pc.`slug`, ''project'', pc.`seed`, pc.`sort_order`, NOW(), NOW() FROM `project_categories` pc WHERE NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`type` = ''project'' AND c.`name` = pc.`title`) AND NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`slug` = pc.`slug`)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(@hasOld = 0, 'SELECT 1', 'INSERT INTO `categories` (`name`, `slug`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) SELECT pc.`title`, CONCAT(''project-'', pc.`slug`, ''-'', pc.`id`), ''project'', pc.`seed`, pc.`sort_order`, NOW(), NOW() FROM `project_categories` pc WHERE NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`type` = ''project'' AND c.`name` = pc.`title`) AND EXISTS (SELECT 1 FROM `categories` c WHERE c.`slug` = pc.`slug`) AND NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`slug` = CONCAT(''project-'', pc.`slug`, ''-'', pc.`id`))');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(@hasOld = 0, 'SELECT 1', 'INSERT INTO `categories` (`name`, `slug`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) SELECT pc.`title`, CONCAT(''project-'', pc.`slug`, ''-'', pc.`id`, ''-2''), ''project'', pc.`seed`, pc.`sort_order`, NOW(), NOW() FROM `project_categories` pc WHERE NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`type` = ''project'' AND c.`name` = pc.`title`) AND EXISTS (SELECT 1 FROM `categories` c WHERE c.`slug` IN (pc.`slug`, CONCAT(''project-'', pc.`slug`, ''-'', pc.`id`))) AND NOT EXISTS (SELECT 1 FROM `categories` c WHERE c.`slug` = CONCAT(''project-'', pc.`slug`, ''-'', pc.`id`, ''-2''))');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(@hasOld = 0, 'SELECT 1', 'UPDATE `project_items` pi INNER JOIN `project_categories` pc ON pc.`id` = pi.`project_category_id` INNER JOIN `categories` c ON c.`type` = ''project'' AND c.`name` = pc.`title` SET pi.`project_category_id` = c.`id`');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @hasFk := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'project_items'
      AND CONSTRAINT_NAME = 'project_items_project_category_id_foreign'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql := IF(@hasFk > 0, 'SELECT 1', 'ALTER TABLE `project_items` ADD CONSTRAINT `project_items_project_category_id_foreign` FOREIGN KEY (`project_category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

DROP TABLE IF EXISTS `project_categories`;

-- 4) 2026_12_14_130000_rename_project_category_type
UPDATE `categories` SET `type` = 'projects' WHERE `type` = 'project';

-- 5) 2026_12_14_140000_drop_categories_slug
SET @hasSlugIndex := (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND INDEX_NAME = 'categories_slug_unique'
);
SET @sql := IF(@hasSlugIndex = 0, 'SELECT 1', 'ALTER TABLE `categories` DROP INDEX `categories_slug_unique`');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @hasSlug := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'slug'
);
SET @sql := IF(@hasSlug = 0, 'SELECT 1', 'ALTER TABLE `categories` DROP COLUMN `slug`');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Rename portfolio/project tables to the new naming
SET @fkGallery := (
    SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'project_gallery_images'
      AND COLUMN_NAME = 'project_item_id' AND REFERENCED_TABLE_NAME IS NOT NULL
    LIMIT 1
);
SET @sql := IF(@fkGallery IS NULL, 'SELECT 1',
    CONCAT('ALTER TABLE `project_gallery_images` DROP FOREIGN KEY `', @fkGallery, '`'));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @hasProjects := (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects');
SET @hasProjectItems := (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='project_items');
SET @hasPortfolio := (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portfolio');
SET @sql := IF(@hasProjects=1 AND @hasProjectItems=1 AND @hasPortfolio=0,
    'RENAME TABLE `projects` TO `portfolio`, `project_items` TO `projects`',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @hasGalleryFk := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'project_gallery_images'
      AND CONSTRAINT_NAME = 'project_gallery_images_project_id_foreign' AND CONSTRAINT_TYPE='FOREIGN KEY'
);
SET @hasProjects := (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects');
SET @sql := IF(@hasGalleryFk=0 AND @hasProjects=1,
    'ALTER TABLE `project_gallery_images` ADD CONSTRAINT `project_gallery_images_project_id_foreign` FOREIGN KEY (`project_item_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET FOREIGN_KEY_CHECKS = 1;

-- Local data (seed + dynamic/admin-added rows)
-- admins
INSERT IGNORE INTO `admins` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'Admin', 'admin@bct.com', 'superadmin', '2026-09-07 03:52:04', '$2y$12$IR2nAZxvZFloRzTLJaOMquPmGcq0MF6/y77T0WAHQYS4AiOLcFNz6', 'nF9ffOmtZj', '2026-09-07 03:52:06', '2026-09-07 03:52:06');
INSERT IGNORE INTO `admins` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES ('3', 'dsd', 'vvv@ccc.cc', 'admin', NULL, '$2y$12$at9ISFPspqW8Bb7c7U2bK.3lSS0uikm8mU0PW6YHxTLOi0Bo5s1DK', NULL, '2026-12-12 15:30:13', '2026-12-12 15:30:13');

-- categories
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Textile & Garments', 'web', '1', '1', '2026-09-16 17:28:44', '2026-09-16 17:28:44');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Fashion & Retail', 'web', '1', '2', '2026-09-16 17:28:44', '2026-09-16 17:28:44');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'IT & Engineering', 'web', '1', '3', '2026-09-16 17:28:44', '2026-09-16 17:28:44');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Business & Corporate', 'web', '1', '4', '2026-09-16 17:28:44', '2026-09-16 17:28:44');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Healthcare & Hospitality', 'web', '1', '5', '2026-09-16 17:28:44', '2026-09-16 17:28:44');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', 'Test Repro Cat', 'hosting', '0', '3', '2026-09-17 16:59:33', '2026-12-12 15:30:42');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('14', 'nbib   h', 'web', '0', '2', '2026-09-17 17:26:14', '2026-12-12 15:30:42');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('18', '.net', 'domain', '0', '1', '2026-12-08 11:02:05', '2026-12-12 15:30:42');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('23', 'Development', 'case-study', '1', '1', '2026-12-12 17:29:13', '2026-12-12 17:29:13');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('24', 'Woo Commerce', 'case-study', '1', '2', '2026-12-12 17:29:13', '2026-12-12 17:29:13');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('25', 'CRM Solutions', 'case-study', '1', '3', '2026-12-12 17:29:13', '2026-12-12 17:29:13');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('26', 'Web Design', 'case-study', '1', '4', '2026-12-12 17:29:13', '2026-12-12 17:29:13');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('27', 'IT Support', 'case-study', '1', '5', '2026-12-12 17:29:13', '2026-12-12 17:29:13');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('29', 'fbb', 'case-study', '0', '2', '2026-12-13 03:48:26', '2026-12-13 03:49:15');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('30', 'fe', 'case-study', '0', '1', '2026-12-13 03:49:13', '2026-12-13 03:49:15');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('35', 'Business Websites', 'projects', '1', '1', '2026-12-14 14:54:17', '2026-12-14 14:54:17');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('36', 'E-Commerce', 'projects', '1', '2', '2026-12-14 14:54:17', '2026-12-14 14:54:17');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('37', 'Corporate Branding', 'projects', '1', '3', '2026-12-14 14:54:17', '2026-12-14 14:54:17');
INSERT IGNORE INTO `categories` (`id`, `name`, `type`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('38', 'Web Applications', 'projects', '1', '4', '2026-12-14 14:54:17', '2026-12-14 14:54:17');

-- services
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'IT Strategy & Planning', 'Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap for technology adoption and growth.', '/it-support', '0', '/images/pages/services/sv-1.jpg', 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z', '1', '1', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Web Development', 'Designing and building fast, secure, and scalable websites tailored to your brand and business goals.', NULL, '0', '/images/pages/services/sv-2.jpg', 'M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z', '1', '2', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Cloud Consulting', 'Planning, migrating, and optimising your infrastructure on the cloud for performance and cost efficiency.', NULL, '0', '/images/pages/services/sv-3.jpg', 'M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z', '1', '3', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Machine Learning', 'Building AI-driven models and intelligent automation to extract insights and drive smarter decisions.', NULL, '0', '/images/pages/services/sv-4.jpg', 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z', '1', '4', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', 'House Renovation', 'Complete planning and execution of renovation projects with expert management and quality delivery.', NULL, '0', '/images/pages/services/sv-5.jpg', 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', '1', '5', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', 'Material Supply', 'Reliable supply of high-quality materials to keep your projects on schedule and within budget.', NULL, '0', '/images/pages/services/sv-6.jpg', 'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z', '1', '6', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', 'General Contracting', 'End-to-end management of construction and delivery projects from concept to completion.', NULL, '0', '/images/pages/services/sv-7.jpg', 'M11.42 15.17l-5.1-5.1m0 0L11.42 4.97m-5.1 5.1H21M3 3h.01M3 21h.01', '1', '7', '2026-12-12 17:29:11', '2026-12-12 17:29:11');
INSERT IGNORE INTO `services` (`id`, `title`, `description`, `link`, `show_on_homepage`, `image`, `icon`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('10', 'Architecture Design', 'Creative, functional architectural designs that bring your vision to life with precision and style.', NULL, '0', '/images/pages/services/sv-8.jpg', 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21', '1', '8', '2026-12-12 17:29:11', '2026-12-12 17:29:11');

-- hosting_plans
INSERT IGNORE INTO `hosting_plans` (`id`, `category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', NULL, 'VPS Hosting', 'Outgrown shared hosting? Try a VPS.', '1500', 'From', 'BDT', '[\"Upto 16GB Memory\",\"Upto 8 CPU Cores\",\"Upto 1TB SSD Disk\",\"10 TB Bandwidth\",\"1Gbps Uplink Port\"]', '/contact', '0', '1', '1', '2026-11-04 17:20:26', '2026-11-04 17:20:26');
INSERT IGNORE INTO `hosting_plans` (`id`, `category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', NULL, 'Reseller Hosting', 'Resell web hosting and make money!', '3000', 'From', 'BDT', '[\"Host Multiple cPanel Accounts\",\"WHM Reseller Management Panel\",\"Hosting Automation Software\",\"Legal Documents & Tutorials\",\"Free Assistance to Get Started\"]', '/contact', '1', '1', '2', '2026-11-04 17:20:26', '2026-11-04 17:20:26');
INSERT IGNORE INTO `hosting_plans` (`id`, `category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', NULL, 'Dedicated Servers', 'For ultimate performance and control.', '6000', 'From', 'BDT', '[\"Upto 128GB DDR3 Memory\",\"Upto 32 CPU Cores\",\"SSD or SATA Hard Disks\",\"25TB Bandwidth\",\"1Gbps Uplink Port\"]', '/contact', '0', '1', '3', '2026-11-04 17:20:26', '2026-11-04 17:20:26');
INSERT IGNORE INTO `hosting_plans` (`id`, `category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', '9', 'VPS Hosting', 'Outgrown Shared hosting? Try aVPS', '1500', 'From', 'BDT', '[\"Upto 16GB Memory\",\"Upto 8 CPU Cores\",\"Upto 1TB SSD Disk\",\"10 TB Bandwidth\",\"1Gbps Uplink Port\"]', 'https://hosting.bct.com.bd/whmcs/cart.php?gid=3', '0', '0', '0', '2026-11-04 17:24:15', '2026-12-08 11:03:46');

-- domain_plans
INSERT IGNORE INTO `domain_plans` (`id`, `category_id`, `name`, `tagline`, `price`, `price_prefix`, `period`, `features`, `link`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', '18', 'example', 'svdsvv', '500', 'From', 'BDT', '[\"sadd\",\"dsvdsv\",\"sdvsdvs\",\"sdvsvs\"]', '/contact', '1', '0', '1', '2026-12-08 11:02:45', '2026-12-08 11:02:45');

-- case_studies
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Custom Web Platform', 'custom-web-platform', '23', '/images/pages/case-study/case_4_1.jpg', '<p>We designed and built a custom web platform for a growing business that had outgrown its off-the-shelf tools. The new platform centralises operations, automates repetitive workflows and gives the team a single source of truth.</p><p>Built with a modern, scalable stack, the platform is fast, secure and ready to grow with the company.</p>', NULL, '1', '1', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'E-Commerce Store Build', 'e-commerce-store-build', '24', '/images/pages/case-study/case_4_2.jpg', '<p>A complete WooCommerce store build for a retail brand, covering product catalogue setup, secure checkout, payment gateways and shipping integration.</p><p>The result is a conversion-focused storefront that is easy for the client to manage and simple for customers to shop on any device.</p>', NULL, '1', '2', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Sales CRM Integration', 'sales-crm-integration', '25', '/images/pages/case-study/case_4_3.jpg', '<p>We integrated a sales CRM with the client\'s existing website and communication tools, giving the sales team a clear view of every lead and customer interaction.</p><p>Automated follow-ups and centralised data helped reduce manual work and improved the speed of the sales pipeline.</p>', NULL, '1', '3', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Corporate Website Redesign', 'corporate-website-redesign', '26', '/images/pages/case-study/case_4_4.jpg', '<p>A full redesign of a corporate website with a focus on clarity, performance and a modern brand presence. The new design makes key information easier to find for visitors and prospects.</p><p>Responsive layouts and a cleaner content structure deliver a consistent experience across desktop and mobile.</p>', NULL, '1', '4', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Managed IT Support', 'managed-it-support', '27', '/images/pages/case-study/case_4_5.jpg', '<p>An ongoing managed IT support engagement covering monitoring, maintenance and helpdesk assistance for a growing team.</p><p>Proactive maintenance and quick response times keep the client\'s systems reliable and their people productive.</p>', NULL, '1', '5', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', 'Mobile App Development', 'mobile-app-development', '23', '/images/pages/case-study/case_4_6.jpg', '<p>We developed a mobile application that puts the client\'s services directly in their customers\' hands, with a smooth, intuitive experience on both iOS and Android.</p><p>The app includes secure accounts, push notifications and a clean interface designed for everyday use.</p>', NULL, '1', '6', '2026-12-12 17:29:13', '2026-12-12 19:19:58');
INSERT IGNORE INTO `case_studies` (`id`, `title`, `slug`, `category_id`, `image`, `description`, `link`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', 'Brand Landing Page', 'brand-landing-page', '26', '/images/pages/case-study/case_4_7.jpg', '<p>A high-impact landing page built to launch a new brand campaign. Clear messaging, strong visuals and focused calls to action guide visitors toward conversion.</p><p>The page is lightweight, fast to load and optimised for both desktop and mobile visitors.</p>', NULL, '1', '7', '2026-12-12 17:29:13', '2026-12-12 19:19:58');

-- portfolio
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', '2', 'Rizqin Abd', 'rizqin-abd', 'https://rizqinabd.com', NULL, '/images/web/portfolio/rizqinabd.png', '1', '1', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', '4', 'Blue Arc Sourcing', 'blue-arc-sourcing', 'https://bluearcsourcing.net', NULL, '/images/web/portfolio/bluearcsourcing.png', '1', '2', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', '1', 'Mahatex BD', 'mahatex-bd', 'https://mahatexbd.com', NULL, '/images/web/portfolio/mahatexbd.png', '1', '3', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', '3', 'Ahead Solar', 'ahead-solar', 'https://aheadsolarbd.com', NULL, '/images/web/portfolio/aheadsolarbd.png', '1', '4', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', '3', 'Bismillah Computer & Technology', 'bismillah-computer-technology', 'https://bct.com.bd', NULL, '/images/web/portfolio/bct.png', '1', '5', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', '3', 'TS Network', 'ts-network', 'https://tsnetwork.net.bd', NULL, '/images/web/portfolio/tsnetwork.png', '1', '6', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', '1', 'Trax Textile', 'trax-textile', 'https://traxtextile.com', NULL, '/images/web/portfolio/traxtextile.png', '1', '7', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', '1', 'Texman BD', 'texman-bd', 'https://texman-bd.com', NULL, '/images/web/portfolio/texman.png', '1', '8', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', '3', 'Limbs Engineering', 'limbs-engineering', 'https://limbsengineering.com', NULL, '/images/web/portfolio/limbsengineering.png', '1', '9', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('10', '4', 'Ignite Global Ltd', 'ignite-global-ltd', 'https://ignitegloballtd.com', NULL, '/images/web/portfolio/ignitegloballtd.png', '1', '10', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('11', '1', 'Flatknit Sourcing', 'flatknit-sourcing', 'https://flatknitsourcing.com', NULL, '/images/web/portfolio/flatknitsourcing.png', '1', '11', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('12', '5', 'BD Paradise', 'bd-paradise', 'https://bdparadise.com', NULL, '/images/web/portfolio/bdparadise.png', '1', '12', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('13', '5', 'RM Nursing BD', 'rm-nursing-bd', 'https://rmnursingbd.com', NULL, '/images/web/portfolio/rmnursingbd.png', '1', '13', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('14', '1', 'Brand Tex BD', 'brand-tex-bd', 'https://brandtexbd.com', NULL, '/images/web/portfolio/brandtexbd.png', '1', '14', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('15', '4', 'Design Hub BD', 'design-hub-bd', 'https://designhub-bd.com', NULL, '/images/web/portfolio/designhubbd.png', '1', '15', '2026-09-16 09:33:28', '2026-09-16 09:33:28');
INSERT IGNORE INTO `portfolio` (`id`, `category_id`, `title`, `slug`, `url`, `description`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('16', '2', 'Lenient Fashion', 'lenient-fashion', 'https://lenientfashion.com', NULL, '/images/web/portfolio/lenientfashion.png', '1', '16', '2026-09-16 09:33:28', '2026-09-16 09:33:28');

-- projects
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', '35', 'Corporate Presence Platform', 'corporate-presence-platform', '/images/pages/projects/project-inner1.jpg', 'A fast, responsive corporate website built to showcase services, build trust and generate qualified leads.', NULL, '1', '1', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', '35', 'Company Profile Redesign', 'company-profile-redesign', '/images/pages/projects/project-inner2.jpg', 'A complete redesign focused on clarity, modern visuals and a smooth browsing experience across devices.', NULL, '1', '2', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', '36', 'Online Store Launch', 'online-store-launch', '/images/pages/projects/project-inner3.jpg', 'A conversion-focused storefront with secure checkout, product management and order tracking.', NULL, '1', '3', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', '36', 'Multi-Vendor Marketplace', 'multi-vendor-marketplace', '/images/pages/projects/project-inner4.jpg', 'A scalable marketplace connecting vendors and buyers with dashboards, payments and reporting.', NULL, '1', '4', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', '37', 'Brand Identity System', 'brand-identity-system', '/images/pages/projects/project-inner5.jpg', 'Logo, colour palette, typography and guidelines crafted to give the brand a consistent, professional look.', NULL, '1', '5', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', '37', 'Marketing Collateral Suite', 'marketing-collateral-suite', '/images/pages/projects/project-inner6.jpg', 'Business cards, brochures and social templates designed to extend the brand across every touchpoint.', NULL, '1', '6', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', '38', 'Custom Admin Dashboard', 'custom-admin-dashboard', '/images/pages/projects/project-inner7.jpg', 'An internal dashboard that streamlines operations with real-time data, roles and reporting tools.', NULL, '1', '7', '2026-12-12 18:52:30', '2026-12-12 18:52:30');
INSERT IGNORE INTO `projects` (`id`, `project_category_id`, `title`, `slug`, `image`, `description`, `url`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', '38', 'Service Booking Portal', 'service-booking-portal', '/images/pages/projects/project-inner8.jpg', 'A booking portal with scheduling, notifications and a clean client-facing experience.', NULL, '1', '8', '2026-12-12 18:52:30', '2026-12-12 18:52:30');

-- blog_posts
INSERT IGNORE INTO `blog_posts` (`id`, `title`, `slug`, `category`, `image`, `description`, `author`, `published_date`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Cloud solutions for scalable IT infrastructure.', 'cloud-solutions-for-scalable-it-infrastructure', 'CLOUD', '/images/home/blog/blog-01.jpg', '<p>Cloud computing has transformed how businesses build and scale their IT infrastructure. From shared storage to on-demand compute, organisations can now provision resources in minutes instead of months.</p><p>With the right cloud strategy, businesses reduce capital expenditure, improve resilience and unlock the flexibility needed to grow. Explore how managed cloud services can keep your operations agile.</p>', 'Admin', '2026-04-09', '1', '1', '2026-09-18 09:39:53', '2026-09-23 19:05:43');
INSERT IGNORE INTO `blog_posts` (`id`, `title`, `slug`, `category`, `image`, `description`, `author`, `published_date`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Innovative software solutions for businesses.', 'innovative-software-solutions-for-businesses', 'SOFTWARE', '/images/home/blog/blog-02.jpg', '<p>Modern software streamlines operations, automates repetitive tasks and delivers insights that drive better decisions. Choosing the right tools makes all the difference.</p><p>Whether it is custom development or integrating proven platforms, the goal is the same: software that works for your people and your goals.</p>', 'Admin', '2026-04-09', '1', '2', '2026-09-18 09:39:53', '2026-09-23 19:05:43');
INSERT IGNORE INTO `blog_posts` (`id`, `title`, `slug`, `category`, `image`, `description`, `author`, `published_date`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Practical tips for secure it systems checklist.', 'practical-tips-for-secure-it-systems-checklist', 'CYBERSAFE', '/images/home/blog/blog-03.jpg', '<p>Security is not a one-off project — it is an ongoing process. A practical IT security checklist keeps employees safe, systems patched and data protected.</p><p>Start with the fundamentals: strong passwords, multi-factor authentication, regular backups and keeping software up to date.</p>', 'Admin', '2026-04-09', '1', '3', '2026-09-18 09:39:53', '2026-09-23 19:05:43');

-- faqs
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'How can IT solutions benefit my business?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '1', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'How do I know which IT solution is right for my business?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '2', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'What is your approach to risk management?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '3', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'What is IT Managed Services, and how does it work?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '4', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'How do you ensure data security in IT solutions?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '5', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Can you integrate IT solutions with my existing systems?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '6', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', 'How do you optimize IT infrastructure for scalability?', 'In today\'s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach.', '1', '7', '2026-09-18 13:15:07', '2026-09-18 13:15:07');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', 'dvsdvv', 'vsddvsdvsdvdsv', '0', '0', '2026-09-23 18:27:16', '2026-09-23 18:27:16');
INSERT IGNORE INTO `faqs` (`id`, `question`, `answer`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', 'dsvsdvvsvsv', 'svdvsddsvdv', '0', '0', '2026-09-23 18:27:20', '2026-09-23 18:27:20');

-- footer_settings
INSERT IGNORE INTO `footer_settings` (`id`, `about_text`, `email`, `phone1`, `phone2`, `head_office_address`, `branch_office_address`, `facebook_url`, `twitter_url`, `linkedin_url`, `instagram_url`, `copyright_text`, `created_at`, `updated_at`) VALUES ('1', 'Bismillah Computer & Technology provides modern and secure digital workplaces, focusing on the B2B and B2C market with comprehensive services in IT Managed Services, Telecommunications, Internet, Cloud, Web, Software, Domain, Hosting, and Cyber Security.', 'contact@bct.com.bd', '+880 1972-721388', '+880 9666-777100', 'House# 86, Road# Lake Drive, Sector#7, Uttara, Dhaka, Bangladesh', 'House#6, Road# Shera Bangal Avenue, Block#B, Dolipara Uttara Dhaka-1230', 'https://www.facebook.com/bct.com.bd', 'https://twitter.com/bct.com.bd', 'https://www.linkedin.com/company/bctbd/', 'https://www.instagram.com/bct.com.bd', 'Bismillah Computer & Technology. All Rights Reserved', '2026-11-04 17:20:27', '2026-11-04 17:24:19');

-- footer_links
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'navigation', 'it', 'IT', '/it-support', '1', '1', '2026-11-04 17:20:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'navigation', 'internet', 'Internet', '/internet', '1', '3', '2026-11-04 17:20:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'navigation', 'cloud', 'Cloud', '/cloud', '1', '4', '2026-11-04 17:20:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'navigation', 'web', 'Web', '/web', '1', '2', '2026-11-04 17:20:27', '2026-11-04 17:36:22');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'navigation', 'voice', 'Voice', '/voice', '1', '5', '2026-11-04 17:20:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'navigation', 'contact', 'Contact', '/contact', '1', '8', '2026-11-04 17:20:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', 'bottom', NULL, 'Terms & Conditions', '/terms-conditions', '1', '1', '2026-11-04 17:20:27', '2026-12-09 17:51:39');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', 'bottom', NULL, 'Privacy Policy', '/privacy-policy', '1', '2', '2026-11-04 17:20:27', '2026-12-09 17:51:39');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('11', 'navigation', 'industries', 'Industries', '/industries', '1', '6', '2026-11-04 17:34:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('12', 'navigation', 'pages', 'Pages', '/about', '1', '7', '2026-11-04 17:34:27', '2026-11-04 17:34:27');
INSERT IGNORE INTO `footer_links` (`id`, `section`, `menu_key`, `label`, `url`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES ('13', 'bottom', NULL, 'Refund Policy', '/refund-policy', '1', '3', '2026-12-09 17:51:39', '2026-12-09 17:51:39');

-- gallery_images
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', '/images/pages/gallery/gallery_10_1.jpg', '1', '1', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', '/images/pages/gallery/gallery_10_2.jpg', '1', '2', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', '/images/pages/gallery/gallery_10_3.jpg', '1', '3', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', '/images/pages/gallery/gallery_10_4.jpg', '1', '4', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', '/images/pages/gallery/gallery_10_5.jpg', '1', '5', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', '/images/pages/gallery/gallery_10_6.jpg', '1', '6', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', '/images/pages/gallery/gallery_10_7.jpg', '1', '7', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', '/images/pages/gallery/gallery_10_8.jpg', '1', '8', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('9', '/images/pages/gallery/gallery_10_9.jpg', '1', '9', '2026-09-18 08:14:46', '2026-09-18 08:14:46');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('10', '/images/pages/gallery/gallery_11.jpg', '1', '10', '2026-09-18 08:14:47', '2026-09-18 08:14:47');
INSERT IGNORE INTO `gallery_images` (`id`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('11', '/images/pages/gallery/gallery_11_1.jpg', '1', '11', '2026-09-18 08:14:47', '2026-09-18 08:14:47');

-- hero_slides
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Reliable IT. Real-Time Results.', 'Comprehensive IT Solutions for Digital World', 'Our IT solutions combine modern technologies, expert strategies, and reliable services to meet the evolving technological needs of businesses and organizations.', NULL, '/images/home/hero/hero_1.jpg', '1', '1', '2026-09-17 18:32:30', '2026-09-17 18:32:30');
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Design. Develop. Deliver.', 'Your Vision, Our Web And App Mastery', 'Transform your ideas into powerful digital experiences with innovative web and app solutions designed to streamline operations, improve efficiency, and drive growth.', NULL, '/images/home/hero/hero_2.jpg', '1', '2', '2026-09-17 18:32:30', '2026-09-17 18:32:30');
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Code. Create. Conquer.', 'Unlocking the Future with Digital Solutions', 'Embrace digital transformation with smart technologies and innovative solutions that improve business processes, enhance customer experiences, and create lasting growth.', NULL, '/images/home/hero/hero_3.jpg', '1', '3', '2026-09-17 18:32:30', '2026-09-17 18:32:30');
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Internet', 'BCT & Business Internet', 'High-speed, redundant pipelines keeping your office fast and reliable.', NULL, '/images/home/hero/hero_4.jpg', '1', '4', '2026-09-17 18:32:30', '2026-09-17 18:32:30');
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Cyber Security', 'Cyber Security & Data Protection', 'Proactive real-time monitoring and defenses to keep your data safe.', NULL, '/images/home/hero/hero_5.jpg', '1', '5', '2026-09-17 18:32:30', '2026-09-17 18:32:30');
INSERT IGNORE INTO `hero_slides` (`id`, `subtitle`, `title`, `description`, `link`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Cloud Services', 'Microsoft 365 & Cloud Services', 'Secure email, collaboration and cloud services — set up the right way.', NULL, '/images/home/hero/hero_6.jpg', '1', '6', '2026-09-17 18:32:30', '2026-09-17 18:32:30');

-- locations
INSERT IGNORE INTO `locations` (`id`, `name`, `region`, `address`, `phone1`, `phone2`, `email`, `directions_link`, `color`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Head Office', 'Dhaka, Bangladesh', 'House# 86, Road# Lake Drive, Sector#7, Uttara, Dhaka, Bangladesh', '+880 1313010180', '+880 9666777009', 'contact@bct.com.bd', 'https://www.google.com/maps/search/House+86+Road+Lake+Drive+Sector+7+Uttara+Dhaka+Bangladesh', 'blue', '1', '1', '2026-09-18 09:39:57', '2026-09-18 09:39:57');
INSERT IGNORE INTO `locations` (`id`, `name`, `region`, `address`, `phone1`, `phone2`, `email`, `directions_link`, `color`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Branch Office', 'Dhaka, Bangladesh', 'House#6, Road# Shera Bangal Avenue, Block#B, Dolipara, Uttara, Dhaka-1230', '+880 1313010180', '+880 9666777009', 'contact@bct.com.bd', 'https://www.google.com/maps/search/House+6+Road+Shera+Bangal+Avenue+Block+B+Dolipara+Uttara+Dhaka+1230', 'purple', '1', '2', '2026-09-18 09:39:57', '2026-09-18 09:39:57');
INSERT IGNORE INTO `locations` (`id`, `name`, `region`, `address`, `phone1`, `phone2`, `email`, `directions_link`, `color`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'dvdv', 'vdvdvdv', 'vdvsv f fd f', '+8801631112475', '+8801631112476', NULL, NULL, 'blue', '0', '0', '2026-09-23 18:26:48', '2026-09-23 18:26:48');

-- marquee_items
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'NETWORK SETUP', '1', '1', '2026-09-21 19:36:06', '2026-09-21 19:36:06');
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'SOLUTIONS', '1', '2', '2026-09-21 19:36:06', '2026-09-21 19:36:06');
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'CONSULTING', '1', '3', '2026-09-21 19:36:06', '2026-09-21 19:36:06');
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'IT SERVICES', '1', '4', '2026-09-21 19:36:06', '2026-09-21 19:36:06');
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('10', 'bd', '0', '2', '2026-12-13 03:56:06', '2026-12-13 03:56:13');
INSERT IGNORE INTO `marquee_items` (`id`, `text`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('11', 'rgh', '0', '1', '2026-12-13 03:56:11', '2026-12-13 03:56:13');

-- pricing_plans
INSERT IGNORE INTO `pricing_plans` (`id`, `name`, `price`, `period`, `features`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Basic Package', '৳199.00', '/Monthly', '[\"Community Support\",\"Dedicated Tech Experts\",\"Unlimited Storage\",\"Custom Domains\",\"24\\/7 System Monitoring\"]', '0', '1', '1', '2026-09-18 09:39:55', '2026-09-18 09:39:55');
INSERT IGNORE INTO `pricing_plans` (`id`, `name`, `price`, `period`, `features`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Standard Package', '৳299.00', '/Monthly', '[\"Community Support\",\"Dedicated Tech Experts\",\"Unlimited Storage\",\"Custom Domains\",\"24\\/7 System Monitoring\"]', '1', '1', '2', '2026-09-18 09:39:55', '2026-09-18 09:39:55');
INSERT IGNORE INTO `pricing_plans` (`id`, `name`, `price`, `period`, `features`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Premium Package', '৳399.00', '/Monthly', '[\"Community Support\",\"Dedicated Tech Experts\",\"Unlimited Storage\",\"Custom Domains\",\"24\\/7 System Monitoring\"]', '0', '1', '3', '2026-09-18 09:39:55', '2026-09-18 09:39:55');
INSERT IGNORE INTO `pricing_plans` (`id`, `name`, `price`, `period`, `features`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', '10 MBPS', '1000', 'monthly', '[\"sdfvvsvdsvsv\",\"sdvsdv\",\"vs\",\"dvdv\",\"sdv\"]', '1', '0', '0', '2026-09-23 18:27:08', '2026-10-06 09:58:24');
INSERT IGNORE INTO `pricing_plans` (`id`, `name`, `price`, `period`, `features`, `featured`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', '15 MBPS', '1111', 'monthly', '[\"wddw\",\"dwdwd\"]', '0', '0', '0', '2026-10-06 08:31:22', '2026-10-06 09:58:35');

-- team_members
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Tamzid Hasan', 'IT Consultant', 'Consultant', '/images/home/team/thp.png', NULL, NULL, NULL, NULL, '1', '1', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Tanzim Hasan Anik', 'Director', 'Director', '/images/home/team/tha.jpg', NULL, NULL, NULL, NULL, '1', '2', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Nazmul Apple', 'System Engineer', 'Engineer', '/images/home/team/na.jpeg', NULL, NULL, NULL, NULL, '1', '3', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Habibullah Mezbah', 'Web Developer', 'Developer', '/images/home/team/hm.png', NULL, NULL, NULL, NULL, '1', '4', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Ahsan Ahmed Rakib', 'Software Engineer', 'Engineer', '/images/home/team/aar.jpg', NULL, NULL, NULL, NULL, '1', '5', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Md. Tarikul Islam', 'Technical Support Engineer', 'Engineer', '/images/home/team/ti.jfif', NULL, NULL, NULL, NULL, '1', '6', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('7', 'Rizwan Sadat', 'IT Executive', 'Executive', '/images/home/team/rs.jpeg', NULL, NULL, NULL, NULL, '1', '7', '2026-09-17 06:13:01', '2026-09-17 06:13:01');
INSERT IGNORE INTO `team_members` (`id`, `name`, `role`, `label`, `image`, `facebook`, `instagram`, `linkedin`, `x`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('8', 'Chandra Barai', 'Marketing Executive & Customer Support', 'Executive', '/images/home/team/cb.jpeg', NULL, NULL, NULL, NULL, '1', '8', '2026-09-17 06:13:01', '2026-09-17 06:13:01');

-- testimonials
INSERT IGNORE INTO `testimonials` (`id`, `name`, `role`, `quote`, `avatar`, `rating`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Bisirat Futsum', 'Digital Manager', 'Their IT solutions greatly improved our workflow and enhanced productivity across teams. Reliable technology services we can always trust. The team delivered innovative strategies.', '/images/home/avatar-01.jpg', '5', '1', '1', '2026-12-08 11:23:56', '2026-12-08 11:23:56');
INSERT IGNORE INTO `testimonials` (`id`, `name`, `role`, `quote`, `avatar`, `rating`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Marcus Vance', 'CTO, TechCorp', 'Working with this team transformed our digital operations. Their proactive support and seamless implementation exceeded all our initial expectations.', '/images/home/avatar-02.jpg', '5', '1', '2', '2026-12-08 11:23:56', '2026-12-08 11:23:56');
INSERT IGNORE INTO `testimonials` (`id`, `name`, `role`, `quote`, `avatar`, `rating`, `seed`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Sarah Jenkins', 'Operations Lead', 'Exceptional quality of work and incredible communication. They guided us every step of the way to complete our cloud migration smoothly.', '/images/home/avatar-03.jpg', '5', '1', '3', '2026-12-08 11:23:56', '2026-12-08 11:23:56');

-- contact_messages
INSERT IGNORE INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES ('3', '5tt4ttt', 'a@gmail.com', '01631112475', 'ffffffff', 'efwfffff e fwfef', '0', '2026-09-23 19:52:27', '2026-09-23 19:52:27');

-- Migration rows for the last 5 migrations
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_100000_drop_image_from_project_categories_table', 24);
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_100001_create_project_gallery_images_table', 25);
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_120000_migrate_project_categories_to_categories_table', 26);
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_130000_rename_project_category_type', 27);
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_12_14_140000_drop_categories_slug', 28);

-- BCT import complete.
