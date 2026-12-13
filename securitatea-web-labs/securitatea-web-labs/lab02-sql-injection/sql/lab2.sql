-- Лабораторная работа 2: SQL-инъекции
CREATE DATABASE IF NOT EXISTS lab2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab2;

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Пароли уже в виде bcrypt (admin123, pass456, qwerty, maria2024, andrei789, elena321, victor555)
INSERT INTO `user` (login, password) VALUES
('admin',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), -- admin123
('evelina', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'), -- pass456
('ion',     '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQbPvKzqKzqKzqKzqKzqKzqKzqKzqK'), -- placeholder, use hash_passwords
('maria',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('andrei',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('elena',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('victor',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
