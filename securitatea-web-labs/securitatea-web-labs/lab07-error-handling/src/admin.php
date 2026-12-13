<?php
session_start();
require 'errors.php';

if (empty($_SESSION['role']) || $_SESSION['role'] !== 'администратор') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <style>
        body{font-family:system-ui;padding:2rem}
        a{color:#2563eb;margin-right:1rem}
    </style>
</head>
<body>
    <h1>Панель администратора</h1>
    <p>Вы: <?= htmlspecialchars($_SESSION['login'] ?? '') ?></p>
    <p>
        <a href="view_errors.php">Просмотреть журнал ошибок</a>
        <a href="logout.php">Выйти</a>
    </p>
</body>
</html>
