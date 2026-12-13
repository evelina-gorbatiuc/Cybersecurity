<?php
require 'auth.php';
require_permission($pdo, 'manager_panel');

$users = $pdo->query("SELECT id, login, role FROM `user` ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель менеджера</title>
    <style>
        body{font-family:system-ui;padding:2rem;background:#f8fafc}
        .card{background:#fff;padding:1.5rem 2rem;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.05);max-width:800px}
        table{border-collapse:collapse;width:100%;margin-top:1rem}
        th,td{border:1px solid #e2e8f0;padding:.5rem .8rem;text-align:left}
        th{background:#f1f5f9}
        a{color:#2563eb;margin-right:.6rem}
        .top{display:flex;justify-content:space-between;align-items:center}
        .btn-del{color:#b91c1c}
    </style>
</head>
<body>
<div class="card">
    <div class="top">
        <div>
            <h1>Панель менеджера</h1>
            <p>Вы: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong></p>
        </div>
        <a href="logout.php">Выйти</a>
    </div>

    <h2>Учётные записи</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Логин</th><th>Роль</th><th>Действия</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['login']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td>
                    <?php if ($u['role'] === 'менеджер'): ?>
                        <a href="edit_user.php?id=<?= (int)$u['id'] ?>">Изменить</a>
                        <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                            <a href="delete_user.php?id=<?= (int)$u['id'] ?>" class="btn-del"
                               onclick="return confirm('Удалить пользователя?')">Удалить</a>
                        <?php endif; ?>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
