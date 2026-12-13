<?php
/**
 * Просмотр журнала ошибок — только администратор
 * (требует auth.php и permission view_errors из предыдущих лаб)
 */
session_start();
require 'errors.php';

// Упрощённая проверка (в реальном проекте — require_permission)
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'администратор') {
    http_response_code(403);
    echo '<h1>403. Доступ запрещён</h1><p><a href="login.php">Войти</a></p>';
    exit;
}

$filter = $_GET['level'] ?? '';
$lines  = [];
if (file_exists(ERROR_LOG_FILE)) {
    $raw = file(ERROR_LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $raw = array_reverse($raw);
    foreach ($raw as $line) {
        $parts = explode(' | ', $line, 6);
        if (count($parts) < 6) continue;
        if ($filter && $parts[3] !== $filter) continue;
        $lines[] = $parts;
    }
}

$levels = ['WARNING', 'NOTICE', 'DEPRECATED', 'EXCEPTION', 'FATAL'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Журнал ошибок</title>
    <style>
        body{font-family:system-ui;padding:1.5rem;background:#f8fafc}
        table{border-collapse:collapse;width:100%;font-size:.88rem;background:#fff}
        th,td{border:1px solid #e2e8f0;padding:.4rem .6rem;text-align:left}
        th{background:#f1f5f9}
        .EXCEPTION,.FATAL{background:#fef2f2}
        .WARNING{background:#fffbeb}
        select,button{padding:.35rem .6rem}
        a{color:#2563eb}
    </style>
</head>
<body>
    <h1>Журнал ошибок</h1>
    <p><a href="admin.php">← Назад</a></p>

    <form method="get" style="margin-bottom:1rem">
        <label>Уровень:
            <select name="level">
                <option value="">— все —</option>
                <?php foreach ($levels as $l): ?>
                <option value="<?= $l ?>" <?= $filter === $l ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Фильтр</button>
    </form>

    <table>
        <thead>
            <tr><th>Время</th><th>IP</th><th>Пользователь</th><th>Уровень</th><th>Сообщение</th><th>Файл</th></tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $p): ?>
            <tr class="<?= htmlspecialchars($p[3]) ?>">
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
