-- Live server (cPanel / phpMyAdmin) SQL equivalent of
-- 2026_12_19_000000_add_button_text_to_pricing_and_domain_hosting_plans.php
-- Run this in phpMyAdmin when the migration cannot be run with artisan on the live server.

ALTER TABLE `pricing_plans` ADD COLUMN `button_text` VARCHAR(255) NULL;
UPDATE `pricing_plans` SET `button_text` = 'Buy' WHERE `button_text` IS NULL;

ALTER TABLE `domain_hosting_plans` ADD COLUMN `button_text` VARCHAR(255) NULL;
UPDATE `domain_hosting_plans` SET `button_text` = 'Get Started' WHERE `button_text` IS NULL;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_19_000000_add_button_text_to_pricing_and_domain_hosting_plans', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`;
