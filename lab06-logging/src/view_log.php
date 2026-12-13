<?php
require 'auth.php';
require_permission($pdo, 'view_log');
write_log('VIEW_LOG', 'просмотр журнала');

$filter = $_GET['event'] ?? '';
$lines  = [];
if (file_exists(LOG_FILE)) {
    $raw = file(LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $raw = array_reverse($raw); // новые сверху
    $raw = array_slice($raw, 0, 300);

    foreach ($raw as $line) {
        $parts = explode(' | ', $line, 6);
        if (count($parts) < 6) continue;
        if ($filter && $parts[4] !== $filter) continue;
        $lines[] = $parts;
    }
}

$suspicious = ['LOGIN_FAILED', 'LOGIN_BLOCKED_INPUT', 'ACCESS_DENIED', 'USER_DELETE'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Журнал действий</title>
    <style>
        body{font-family:system-ui;padding:1.5rem;background:#f8fafc}
        table{border-collapse:collapse;width:100%;font-size:.9rem;background:#fff}
        th,td{border:1px solid #e2e8f0;padding:.45rem .7rem;text-align:left}
        th{background:#f1f5f9;position:sticky;top:0}
        .warn{background:#fef2f2}
        .filter{margin-bottom:1rem}
        select,button{padding:.4rem .7rem}
        a{color:#2563eb}
    </style>
</head>
<body>
    <h1>Журнал действий</h1>
    <p><a href="admin.php">← Назад в панель</a></p>

    <form class="filter" method="get">
        <label>Фильтр по событию:
            <select name="event">
                <option value="">— все —</option>
                <?php
                $events = ['LOGIN_SUCCESS','LOGIN_FAILED','LOGIN_BLOCKED_INPUT','LOGOUT','ACCESS_DENIED','VIEW_LOG','USER_EDIT','USER_DELETE'];
                foreach ($events as $e):
                ?>
                <option value="<?= $e ?>" <?= $filter === $e ? 'selected' : '' ?>><?= $e ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Показать</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Время</th><th>IP</th><th>Пользователь</th><th>Роль</th><th>Событие</th><th>Детали</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $p): ?>
            <tr class="<?= in_array($p[4], $suspicious) ? 'warn' : '' ?>">
                <td><?= htmlspecialchars($p[0]) ?></td>
                <td><?= htmlspecialchars($p[1]) ?></td>
                <td><?= htmlspecialchars($p[2]) ?></td>
                <td><?= htmlspecialchars($p[3]) ?></td>
                <td><?= htmlspecialchars($p[4]) ?></td>
                <td><?= htmlspecialchars($p[5] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
