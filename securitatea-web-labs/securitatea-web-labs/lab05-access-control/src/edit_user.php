<?php
require 'auth.php';
require_permission($pdo, 'edit_user');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM `user` WHERE id = ? AND role = ?');
$stmt->execute([$id, 'менеджер']);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(403);
    include '403.php';
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newLogin = trim($_POST['login'] ?? '');
    $newPass  = $_POST['password'] ?? '';

    if ($newLogin === '') {
        $message = 'Логин не может быть пустым.';
    } else {
        if ($newPass !== '') {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE `user` SET login = ?, password = ? WHERE id = ?');
            $stmt->execute([$newLogin, $hash, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE `user` SET login = ? WHERE id = ?');
            $stmt->execute([$newLogin, $id]);
        }
        header('Location: manager.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Изменить пользователя</title>
    <style>
        body{font-family:system-ui;padding:2rem}
        label{display:block;margin-bottom:1rem}
        input{padding:.5rem;width:280px}
        button{padding:.5rem 1.2rem;background:#2563eb;color:#fff;border:none;border-radius:6px;cursor:pointer}
    </style>
</head>
<body>
    <h1>Изменить пользователя</h1>
    <?php if ($message): ?><p style="color:#b91c1c"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="post">
        <label>Логин <input type="text" name="login" value="<?= htmlspecialchars($user['login']) ?>" required></label>
        <label>Новый пароль (оставьте пустым, чтобы не менять)
            <input type="password" name="password">
        </label>
        <button type="submit">Сохранить</button>
        <a href="manager.php">Отмена</a>
    </form>
</body>
</html>
