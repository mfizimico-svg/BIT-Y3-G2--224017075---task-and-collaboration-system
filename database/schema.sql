-- Task & Project Collaboration System — Database Schema (3NF)
-- Student: MFIZI MICO MICO (Reg. No: 224017075)
-- Engine: MySQL / MariaDB (InnoDB, utf8mb4)

CREATE DATABASE IF NOT EXISTS `task_collaboration_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `task_collaboration_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users table
CREATE TABLE `users` (
    `user_id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(50)  NOT NULL,
    `email`         VARCHAR(120) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role`          ENUM('admin', 'manager', 'member') NOT NULL DEFAULT 'member',
    `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Projects table
CREATE TABLE `projects` (
    `project_id`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`       VARCHAR(150) NOT NULL,
    `description` TEXT         NOT NULL,
    `owner_id`    INT UNSIGNED NOT NULL,
    `deadline`    DATE         NOT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`project_id`),
    KEY `idx_projects_owner` (`owner_id`),
    KEY `idx_projects_deadline` (`deadline`),
    CONSTRAINT `fk_projects_owner`
        FOREIGN KEY (`owner_id`) REFERENCES `users` (`user_id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tasks table
CREATE TABLE `tasks` (
    `task_id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_id`  INT UNSIGNED NOT NULL,
    `title`       VARCHAR(180) NOT NULL,
    `description` TEXT         NULL,
    `assigned_to` INT UNSIGNED NOT NULL,
    `status`      ENUM('todo', 'in_progress', 'review', 'done') NOT NULL DEFAULT 'todo',
    `priority`    ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
    `due_date`    DATE         NOT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`task_id`),
    KEY `idx_tasks_project` (`project_id`),
    KEY `idx_tasks_assigned_to` (`assigned_to`),
    KEY `idx_tasks_status` (`status`),
    KEY `idx_tasks_priority` (`priority`),
    CONSTRAINT `fk_tasks_project`
        FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_tasks_assigned_to`
        FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Comments table
CREATE TABLE `comments` (
    `comment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `task_id`    INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `body`       TEXT         NOT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`comment_id`),
    KEY `idx_comments_task` (`task_id`),
    KEY `idx_comments_user` (`user_id`),
    CONSTRAINT `fk_comments_task`
        FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_comments_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
