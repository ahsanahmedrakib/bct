-- BCT live (cPanel / phpMyAdmin): internet hero slides
-- Equivalent of migration 2026_12_17_000001_create_internet_hero_slides_table
-- plus its seed rows. Run this once in phpMyAdmin on the live server.
-- The INSERT into `migrations` at the end stops Laravel re-running the
-- migration later ("migrate" cannot be run on cPanel).

CREATE TABLE IF NOT EXISTS `internet_hero_slides` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `subtitle` VARCHAR(255) NULL DEFAULT NULL,
    `title` VARCHAR(255) NULL DEFAULT NULL,
    `description` TEXT NULL,
    `link` VARCHAR(500) NULL DEFAULT NULL,
    `button` VARCHAR(255) NULL DEFAULT NULL,
    `alt` VARCHAR(255) NULL DEFAULT NULL,
    `image` VARCHAR(255) NOT NULL,
    `seed` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed rows (same content as the previous Blade fallback slides; idempotent)
INSERT INTO `internet_hero_slides`
    (`subtitle`, `title`, `description`, `link`, `button`, `alt`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT 'Made for Entertainment', 'Great Broadband with Great Price',
       'A fully dedicated, super-fast, cost-effective and secured internet connection from a BTRC licensed ISP.',
       '#pricing', 'View Pricing', 'BCT broadband internet connection',
       '/images/internet/bct/section.jpg', 1, 1, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `internet_hero_slides` WHERE `image` = '/images/internet/bct/section.jpg');

INSERT INTO `internet_hero_slides`
    (`subtitle`, `title`, `description`, `link`, `button`, `alt`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT 'Licensed ISP - Uttara, Dhaka', 'Dedicated, Secure & Super-Fast',
       'Symmetric fibre throughput with real IP, delivered right to your doorstep - no buffering, day or night.',
       '/contact', 'Contact Us', 'Businesses and homes staying connected with BCT internet',
       '/images/internet/connected.png', 1, 2, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `internet_hero_slides` WHERE `image` = '/images/internet/connected.png');

INSERT INTO `internet_hero_slides`
    (`subtitle`, `title`, `description`, `link`, `button`, `alt`, `image`, `seed`, `sort_order`, `created_at`, `updated_at`)
SELECT '24/7 Local Support', 'Reliable Internet, Around the Clock',
       'Industry-leading customer service and 24/7 phone and online support from a local team that knows you.',
       '/contact', 'Get Connected', 'Reliable BCT internet with backup connectivity',
       '/images/internet/backup.png', 1, 3, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `internet_hero_slides` WHERE `image` = '/images/internet/backup.png');

-- Mark the migration as run (next batch number)

INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_17_000001_create_internet_hero_slides_table',
       COALESCE((SELECT MAX(`batch`) FROM `migrations`), 0) + 1;