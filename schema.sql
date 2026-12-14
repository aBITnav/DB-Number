-- Database schema for DB-Number
-- Stores user names and password_hash(..., PASSWORD_DEFAULT) digests.

CREATE DATABASE IF NOT EXISTS `person`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `person`;

CREATE TABLE IF NOT EXISTS `info` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `USER NAME` VARCHAR(100) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
