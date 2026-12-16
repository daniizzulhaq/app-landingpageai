-- MySQL / MariaDB: run ONCE in the application's database using phpMyAdmin.
-- Upload the updated application files before using the new payment methods.
-- Use this SQL OR `php artisan migrate --force`, not both.

ALTER TABLE `payment_methods`
    ADD COLUMN `type` VARCHAR(20) NOT NULL DEFAULT 'crypto',
    ADD COLUMN `account_name` VARCHAR(255) NULL,
    ADD COLUMN `idr_per_usd` DECIMAL(18,2) NULL,
    ADD COLUMN `instructions` TEXT NULL;

ALTER TABLE `orders`
    ADD COLUMN `payment_type` VARCHAR(20) NOT NULL DEFAULT 'crypto',
    ADD COLUMN `payment_method_name` VARCHAR(255) NULL,
    ADD COLUMN `payment_account_name` VARCHAR(255) NULL,
    ADD COLUMN `payment_qr_image` VARCHAR(255) NULL,
    ADD COLUMN `payment_instructions` TEXT NULL,
    ADD COLUMN `idr_per_usd` DECIMAL(18,2) NULL;

UPDATE `orders` AS o
INNER JOIN `payment_methods` AS p ON p.id = o.payment_method_id
SET o.payment_method_name = p.name,
    o.payment_qr_image = p.qr_image;

-- Record the equivalent Laravel migration so future deployments skip it.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_16_000100_add_local_payment_methods', COALESCE(MAX(`batch`), 0) + 1
FROM (SELECT `batch` FROM `migrations`) AS existing_batches;
