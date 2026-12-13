CREATE DATABASE IF NOT EXISTS lab5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab5;

DROP TABLE IF EXISTS role_permissions;
DROP TABLE IF EXISTS roles;
DROP TABLE IF EXISTS `user`;

CREATE TABLE roles (
    role VARCHAR(50) PRIMARY KEY,
    redirect_page VARCHAR(100) NOT NULL
);

CREATE TABLE `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    FOREIGN KEY (role) REFERENCES roles(role)
);

CREATE TABLE role_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(50) NOT NULL,
    permission VARCHAR(50) NOT NULL,
    UNIQUE KEY (role, permission),
    FOREIGN KEY (role) REFERENCES roles(role)
);

INSERT INTO roles (role, redirect_page) VALUES
('администратор', 'admin.php'),
('менеджер', 'manager.php');

-- Пароли: admin123, pass456, qwerty, maria2024 (bcrypt)
INSERT INTO `user` (login, password, role) VALUES
('admin',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'администратор'),
('evelina', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'менеджер'),
('ion',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'менеджер'),
('maria',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'менеджер');

INSERT INTO role_permissions (role, permission) VALUES
('администратор', 'admin_panel'),
('менеджер', 'manager_panel'),
('менеджер', 'view_users'),
('менеджер', 'edit_user'),
('менеджер', 'delete_user');
