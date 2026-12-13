-- База lab5 + разрешение view_log
CREATE DATABASE IF NOT EXISTS lab5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab5;

-- Добавляем разрешение, если его ещё нет
INSERT IGNORE INTO role_permissions (role, permission) VALUES
('администратор', 'view_log');
