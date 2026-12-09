-- ============================================================================
--  students_db.sql
--  MySQL dump for the PHP/MySQL CRUD assignment (Student Records).
--
--  Local import (XAMPP / MAMP / mysql client):
--      mysql -u root -p < sql/students_db.sql
--  Docker: imported automatically on first boot (see docker-compose.yml).
--  Cloud (Aiven): run the same command against your service, e.g.
--      mysql -h <host> -P <port> -u avnadmin -p --ssl-mode=REQUIRED < sql/students_db.sql
--
--  MySQL 8.0  |  charset utf8mb4  |  engine InnoDB
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- Schema
-- ---------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `students_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `students_db`;

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `first_name`      VARCHAR(60)  NOT NULL,
    `last_name`       VARCHAR(60)  NOT NULL,
    `email`           VARCHAR(120) NOT NULL,
    `phone`           VARCHAR(20)  DEFAULT NULL,
    `course`          VARCHAR(80)  NOT NULL,
    `enrollment_date` DATE         NOT NULL,
    `status`          ENUM('active','inactive','graduated') NOT NULL DEFAULT 'active',
    `created_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_students_email` (`email`),
    KEY `idx_students_last_name` (`last_name`),
    KEY `idx_students_course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Seed data (sample records so the app is not empty on first load)
-- ---------------------------------------------------------------------------
INSERT INTO `students`
    (`first_name`, `last_name`, `email`, `phone`, `course`, `enrollment_date`, `status`)
VALUES
    ('Amara',   'Charles',   'amara.charles@example.com',   '+1 (473) 555-0142', 'CIT234 - Web Development',        '2024-09-02', 'active'),
    ('Devon',   'Joseph',    'devon.joseph@example.com',    '+1 (473) 555-0117', 'CIT247 - Database Design',        '2024-09-02', 'active'),
    ('Kayla',   'Baptiste',  'kayla.baptiste@example.com',  '+1 (473) 555-0193', 'PMT226 - Project Management',     '2024-01-15', 'active'),
    ('Marcus',  'Mitchell',  'marcus.mitchell@example.com', '+1 (473) 555-0164', 'CIT234 - Web Development',        '2023-09-04', 'graduated'),
    ('Shanice', 'Lewis',     'shanice.lewis@example.com',   '+1 (473) 555-0108', 'CIT110 - Programming Fundamentals','2024-09-02', 'active'),
    ('Andre',   'Noel',      'andre.noel@example.com',      '+1 (473) 555-0176', 'CIT247 - Database Design',        '2023-09-04', 'graduated'),
    ('Tiana',   'Regis',     'tiana.regis@example.com',     '+1 (473) 555-0155', 'CIT234 - Web Development',        '2025-01-13', 'active'),
    ('Joshua',  'Francis',   'joshua.francis@example.com',  NULL,                'PMT226 - Project Management',     '2025-01-13', 'inactive'),
    ('Leanna',  'Modeste',   'leanna.modeste@example.com',  '+1 (473) 555-0121', 'CIT110 - Programming Fundamentals','2024-09-02', 'active'),
    ('Keron',   'Thomas',    'keron.thomas@example.com',    '+1 (473) 555-0188', 'CIT247 - Database Design',        '2025-01-13', 'inactive'),
    ('Naomi',   'Williams',  'naomi.williams@example.com',  '+1 (473) 555-0133', 'PMT226 - Project Management',     '2024-01-15', 'active'),
    ('Ethan',   'Duncan',    'ethan.duncan@example.com',    '+1 (473) 555-0199', 'CIT234 - Web Development',        '2025-01-13', 'active');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
--  End of dump
-- ============================================================================
