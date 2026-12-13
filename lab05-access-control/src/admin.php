<?php
require 'auth.php';
require_permission($pdo, 'admin_panel');

// Список разрешений
$perms = $pdo->query('SELECT role, permission FROM role_permissions ORDER BY role, permission')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <style>
        body{font-family:system-ui;padding:2rem;background:#f8fafc}
        .card{background:#fff;padding:1.5rem 2rem;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);max-width:700px}
        table{border-collapse:collapse;width:100%;margin-top:1rem}
        th,td{border:1px solid #e2e8f0;padding:.5rem .8rem;text-align:left}
        th{background:#f1f5f9}
        a{color:#2563eb}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
    </style>
</head>
<body>
<div class="card">
    <div class="top">
        <div>
            <h1>Панель администратора</h1>
            <p>Вы: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong> (<?= htmlspecialchars($_SESSION['role']) ?>)</p>
        </div>
        <a href="logout.php">Выйти</a>
    </div>

    <h2>Роли и разрешения</h2>
    <table>
        <thead><tr><th>Роль</th><th>Разрешение</th></tr></thead>
        <tbody>
            <?php foreach ($perms as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['role']) ?></td>
                <td><?= htmlspecialchars($p['permission']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
