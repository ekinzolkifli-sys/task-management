-- Task Management System — Database Schema v1.0.0
-- Run this SQL to create the required tables.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id`              INT(11)      NOT NULL AUTO_INCREMENT,
  `name`            VARCHAR(150) NOT NULL,
  `email`           VARCHAR(150) NOT NULL,
  `password`        VARCHAR(255) NOT NULL,
  `whatsapp`        VARCHAR(20)  NOT NULL DEFAULT '+60',
  `role`            ENUM('admin','team','client') NOT NULL DEFAULT 'client',
  `language`        ENUM('en','ms') NOT NULL DEFAULT 'en',
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tasks` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(255) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `assigned_to` INT(11)      DEFAULT NULL,
  `status`      ENUM('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `assigned_to` (`assigned_to`),
  CONSTRAINT `fk_task_user`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `task_files` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `task_id`       INT(11)      NOT NULL,
  `uploaded_by`   INT(11)      DEFAULT NULL,
  `filename`      VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `file_size`     INT(11)      NOT NULL,
  `mime_type`     VARCHAR(100) NOT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_file_task`
    FOREIGN KEY (`task_id`)     REFERENCES `tasks`(`id`)  ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT `fk_file_user`
    FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`)  ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
