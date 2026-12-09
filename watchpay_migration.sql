-- WatchPay (Payin) Integration Migration
CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
    ('watchpay_enabled', '0'),
    ('watchpay_base_url', 'https://api.wataiglobal.com'),
    ('watchpay_mch_id', ''),
    ('watchpay_payin_key', ''),
    ('watchpay_pay_type', '101'),
    ('site_base_url', '');

CREATE TABLE IF NOT EXISTS `deposits` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT NOT NULL,
    `amount` DECIMAL(14,2) NOT NULL,
    `gateway` VARCHAR(50) NOT NULL DEFAULT 'watchpay',
    `mch_order_no` VARCHAR(64) NOT NULL,
    `gateway_order_no` VARCHAR(128) NULL,
    `utr_ref` VARCHAR(128) NULL,
    `status` ENUM('pending', 'approved', 'failed', 'rejected') NOT NULL DEFAULT 'pending',
    `admin_note` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `processed_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_mch_order_no` (`mch_order_no`),
    KEY `idx_user_status_created` (`user_id`, `status`, `created_at`),
    KEY `idx_status_created` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
