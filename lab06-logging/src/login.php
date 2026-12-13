<?php
session_name('LAB6SESSID');
session_start();
require 'db.php';
require 'logger.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    // Блокировка опасного ввода
    $dangerous = "/['\";#]|--|\/\*|\*\/|\b(OR|AND|SELECT|UNION)\b/i";
    if (preg_match($dangerous, $login)) {
        write_log('LOGIN_BLOCKED_INPUT', "логин: $login");
        $error = 'Запрещённые символы или слова в логине.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM `user` WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login']   = $user['login'];
            $_SESSION['role']    = $user['role'];

            $stmt = $pdo->prepare('SELECT redirect_page FROM roles WHERE role = ?');
            $stmt->execute([$user['role']]);
            $page = $stmt->fetchColumn() ?: 'login.php';

            write_log('LOGIN_SUCCESS', "переход на $page");
            header("Location: $page");
            exit;
        } else {
            write_log('LOGIN_FAILED', "логин: $login");
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Lab 6</title>
    <style>
        body{font-family:system-ui;background:#f0f2f5;display:flex;min-height:100vh;align-items:center;justify-content:center}
        .box{background:#fff;padding:2rem;border-radius:12px;width:380px;box-shadow:0 4px 20px rgba(0,0,0,.08)}
        label{display:block;margin-bottom:1rem} input{width:100%;padding:.6rem;margin-top:.3rem;border:1px solid #ddd;border-radius:6px}
        button{width:100%;padding:.7rem;background:#2563eb;color:#fff;border:none;border-radius:6px;cursor:pointer}
        .error{background:#fef2f2;color:#b91c1c;padding:.6rem;border-radius:6px;margin-bottom:1rem}
    </style>
</head>
<body>
<div class="box">
    <h1>Вход</h1>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Логин <input type="text" name="login" required></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button type="submit">Войти</button>
    </form>
</div>
</body>
</html>
