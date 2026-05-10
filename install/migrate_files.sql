-- ============================================================
-- Migration: Add task_files table for file upload feature
-- Date: 2026-05-11
-- ============================================================

USE `task_management`;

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
