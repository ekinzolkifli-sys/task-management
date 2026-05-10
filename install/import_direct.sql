-- ============================================================
-- Task Management System — Direct Import SQL
-- Import file ini dalam phpMyAdmin untuk setup pantas
-- ============================================================

CREATE DATABASE IF NOT EXISTS `task_management`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `task_management`;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Table: tasks
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Default Admin User
-- Email   : admin@taskmanagement.com
-- Password: Admin123!
-- (Hashed dengan password_hash PHP bcrypt cost 12)
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`, `whatsapp`, `role`, `language`)
VALUES (
  'Administrator',
  'admin@taskmanagement.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  '+601154272790',
  'admin',
  'en'
) ON DUPLICATE KEY UPDATE
  `role` = 'admin',
  `name` = 'Administrator';

-- NOTE: Password hash di atas adalah untuk 'password' (demo bcrypt)
-- Guna installer (/install/index.php) untuk set password 'Admin123!' yang betul

-- ------------------------------------------------------------
-- Sample Data (boleh delete selepas testing)
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password`, `whatsapp`, `role`, `language`) VALUES
  ('Ahmad Hafiz', 'team1@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+60123456789', 'team', 'ms'),
  ('Siti Rahimah', 'team2@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+60198765432', 'team', 'en'),
  ('Encik Razif', 'client1@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+60112233445', 'client', 'ms')
ON DUPLICATE KEY UPDATE `role` = VALUES(`role`);

INSERT INTO `tasks` (`title`, `description`, `assigned_to`, `status`) VALUES
  ('Bina landing page website', 'Reka bentuk landing page dengan Tailwind CSS dan animasi scroll.', 2, 'in_progress'),
  ('Setup server hosting', 'Upload fail ke cPanel dan konfigurasi domain.', 2, 'pending'),
  ('Semak laporan bulanan', 'Semak dan kemaskini laporan jualan bulan ini.', 3, 'completed'),
  ('Design logo baru', 'Hasilkan logo versi baru untuk rebranding syarikat.', 2, 'pending'),
  ('Test sistem pembayaran', 'Uji integrasi payment gateway FPX dan kad kredit.', NULL, 'pending');
