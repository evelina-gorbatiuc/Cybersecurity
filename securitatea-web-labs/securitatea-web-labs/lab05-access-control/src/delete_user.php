<?php
require 'auth.php';
require_permission($pdo, 'delete_user');

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

// Нельзя удалить себя
if ($id === (int)$_SESSION['user_id']) {
    http_response_code(403);
    include '403.php';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM `user` WHERE id = ? AND role = ?');
$stmt->execute([$id, 'менеджер']);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(403);
    include '403.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM `user` WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: manager.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удаление</title>
</head>
<body style="font-family:system-ui;padding:2rem">
    <h1>Удалить пользователя?</h1>
    <p>Логин: <strong><?= htmlspecialchars($user['login']) ?></strong></p>
    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit" style="background:#b91c1c;color:#fff;padding:.5rem 1.2rem;border:none;border-radius:6px;cursor:pointer">
            Да, удалить
        </button>
        <a href="manager.php">Отмена</a>
    </form>
</body>
</html>
