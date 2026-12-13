<?php
require 'auth.php';
require_permission($pdo, 'admin_panel');
write_log('PAGE_VIEW', 'admin.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <style>
        body{font-family:system-ui;padding:2rem;background:#f8fafc}
        .card{background:#fff;padding:1.5rem 2rem;border-radius:12px;max-width:600px;box-shadow:0 2px 12px rgba(0,0,0,.05)}
        a{color:#2563eb;margin-right:1rem}
    </style>
</head>
<body>
<div class="card">
    <h1>Панель администратора</h1>
    <p>Вы: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong> (<?= htmlspecialchars($_SESSION['role']) ?>)</p>
    <p>
        <a href="view_log.php">Просмотреть журнал действий</a>
        <a href="logout.php">Выйти</a>
    </p>
</div>
</body>
</html>
