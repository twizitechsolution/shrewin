-- Drim1 Color Prediction Game - Admin Index Optimization & TRX Tables Migration
-- This migration script optimizes query performance for high-traffic dashboards 
-- and initializes the required tables for TRX Hash Game Managers.

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Create TRX Manual Prediction Control Tables if missing
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `hastacalita_phalitansa_trx` (
  `shonu` int(11) NOT NULL AUTO_INCREMENT,
  `sankhye` int(11) NOT NULL,
  `banna` varchar(50) NOT NULL,
  `sthiti` varchar(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`shonu`),
  UNIQUE KEY `sankhye_unique` (`sankhye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `hastacalita_phalitansa_trx3` (
  `shonu` int(11) NOT NULL AUTO_INCREMENT,
  `sankhye` int(11) NOT NULL,
  `banna` varchar(50) NOT NULL,
  `sthiti` varchar(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`shonu`),
  UNIQUE KEY `sankhye_unique` (`sankhye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `hastacalita_phalitansa_trx5` (
  `shonu` int(11) NOT NULL AUTO_INCREMENT,
  `sankhye` int(11) NOT NULL,
  `banna` varchar(50) NOT NULL,
  `sthiti` varchar(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`shonu`),
  UNIQUE KEY `sankhye_unique` (`sankhye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `hastacalita_phalitansa_trx10` (
  `shonu` int(11) NOT NULL AUTO_INCREMENT,
  `sankhye` int(11) NOT NULL,
  `banna` varchar(50) NOT NULL,
  `sthiti` varchar(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`shonu`),
  UNIQUE KEY `sankhye_unique` (`sankhye`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 2. Seed TRX Prediction Control Tables with numbers 0-9
-- --------------------------------------------------------

INSERT IGNORE INTO `hastacalita_phalitansa_trx` (`sankhye`, `banna`, `sthiti`) VALUES
(0, 'Red-Violet', '0'),
(1, 'Green', '0'),
(2, 'Red', '0'),
(3, 'Green', '0'),
(4, 'Red', '0'),
(5, 'Green-Violet', '0'),
(6, 'Red', '0'),
(7, 'Green', '0'),
(8, 'Red', '0'),
(9, 'Green', '0');

INSERT IGNORE INTO `hastacalita_phalitansa_trx3` (`sankhye`, `banna`, `sthiti`) VALUES
(0, 'Red-Violet', '0'),
(1, 'Green', '0'),
(2, 'Red', '0'),
(3, 'Green', '0'),
(4, 'Red', '0'),
(5, 'Green-Violet', '0'),
(6, 'Red', '0'),
(7, 'Green', '0'),
(8, 'Red', '0'),
(9, 'Green', '0');

INSERT IGNORE INTO `hastacalita_phalitansa_trx5` (`sankhye`, `banna`, `sthiti`) VALUES
(0, 'Red-Violet', '0'),
(1, 'Green', '0'),
(2, 'Red', '0'),
(3, 'Green', '0'),
(4, 'Red', '0'),
(5, 'Green-Violet', '0'),
(6, 'Red', '0'),
(7, 'Green', '0'),
(8, 'Red', '0'),
(9, 'Green', '0');

INSERT IGNORE INTO `hastacalita_phalitansa_trx10` (`sankhye`, `banna`, `sthiti`) VALUES
(0, 'Red-Violet', '0'),
(1, 'Green', '0'),
(2, 'Red', '0'),
(3, 'Green', '0'),
(4, 'Red', '0'),
(5, 'Green-Violet', '0'),
(6, 'Red', '0'),
(7, 'Green', '0'),
(8, 'Red', '0'),
(9, 'Green', '0');

-- --------------------------------------------------------
-- 3. Optimization Indexes for Fast Queries on Core Operations
-- --------------------------------------------------------

-- Index user accounts search fields and registration dates
ALTER TABLE `shonu_subjects` ADD INDEX `idx_subjects_status_created` (`status`, `createdate`);
ALTER TABLE `shonu_subjects` ADD INDEX `idx_subjects_code_owncode` (`code`, `owncode`);

-- Index deposit transactions for dashboard metrics & grids
ALTER TABLE `thevani` ADD INDEX `idx_thevani_balakedara_sthiti` (`balakedara`, `sthiti`);
ALTER TABLE `thevani` ADD INDEX `idx_thevani_date` (`dinankavannuracisi`);
ALTER TABLE `thevani` ADD INDEX `idx_thevani_ullekha` (`ullekha`);

-- Index withdrawal transactions for dashboard metrics & grids
ALTER TABLE `hintegedukolli` ADD INDEX `idx_hintege_balakedara_sthiti` (`balakedara`, `sthiti`);
ALTER TABLE `hintegedukolli` ADD INDEX `idx_hintege_date` (`dinankavannuracisi`);

-- Index daily salaries payouts
ALTER TABLE `dailysalary` ADD INDEX `idx_salary_status_date` (`status`, `createdate`);

-- Indexing active periods and manual prediction tables for performance
ALTER TABLE `gelluonduhogu` ADD INDEX `idx_period_active` (`atadaaidi`);
ALTER TABLE `gelluonduhogu_trx` ADD INDEX `idx_period_trx` (`atadaaidi`);

-- Indexing core betting tables to speed up dashboard/reports SUM calculations
ALTER TABLE `bajikattuttate` ADD INDEX `idx_bet_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_drei` ADD INDEX `idx_bet_drei_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_funf` ADD INDEX `idx_bet_funf_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_zehn` ADD INDEX `idx_bet_zehn_user_date` (`byabaharkarta`, `tiarikala`);

ALTER TABLE `bajikattuttate_trx` ADD INDEX `idx_bet_trx_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_trx3` ADD INDEX `idx_bet_trx3_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_trx5` ADD INDEX `idx_bet_trx5_user_date` (`byabaharkarta`, `tiarikala`);
ALTER TABLE `bajikattuttate_trx10` ADD INDEX `idx_bet_trx10_user_date` (`byabaharkarta`, `tiarikala`);

SET FOREIGN_KEY_CHECKS = 1;
