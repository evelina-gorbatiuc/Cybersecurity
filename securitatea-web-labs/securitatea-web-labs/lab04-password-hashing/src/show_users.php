<?php
/**
 * Демонстрация содержимого таблицы user (только для лаборатории)
 */
require 'db.php';
$users = $pdo->query('SELECT id, login, password FROM `user` ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица user</title>
    <style>
        body { font-family: system-ui; padding: 2rem; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #cbd5e1; padding: .6rem 1rem; text-align: left; }
        th { background: #f1f5f9; }
        code { font-size: .85rem; word-break: break-all; }
    </style>
</head>
<body>
<h1>Таблица user</h1>
<table>
    <thead>
        <tr><th>ID</th><th>Login</th><th>Password</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= htmlspecialchars($u['login']) ?></td>
            <td><code><?= htmlspecialchars($u['password']) ?></code></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
