USE lab5;

-- Добавляем разрешение view_errors для администратора
INSERT IGNORE INTO role_permissions (role, permission) VALUES
('администратор', 'view_errors');
