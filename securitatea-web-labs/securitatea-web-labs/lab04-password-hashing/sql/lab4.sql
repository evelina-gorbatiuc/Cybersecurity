CREATE DATABASE IF NOT EXISTS lab4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab4;

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Изначально пароли открытым текстом (для демонстрации уязвимости)
INSERT INTO `user` (login, password) VALUES
('admin',   'admin123'),
('evelina', 'pass456'),
('ion',     'qwerty'),
('maria',   'maria2024'),
('andrei',  'andrei789'),
('elena',   'elena321'),
('victor',  'victor555');
