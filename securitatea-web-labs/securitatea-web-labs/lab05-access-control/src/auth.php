<?php
/**
 * Общие функции аутентификации и авторизации
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function has_permission(PDO $pdo, string $permission): bool {
    if (empty($_SESSION['role'])) {
        return false;
    }
    $stmt = $pdo->prepare('SELECT 1 FROM role_permissions WHERE role = ? AND permission = ?');
    $stmt->execute([$_SESSION['role'], $permission]);
    return (bool)$stmt->fetchColumn();
}

function require_permission(PDO $pdo, string $permission) {
    require_login();
    if (!has_permission($pdo, $permission)) {
        http_response_code(403);
        include '403.php';
        exit;
    }
}
