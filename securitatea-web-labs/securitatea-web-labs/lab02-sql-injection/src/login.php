<?php
/**
 * Лабораторная 2 — защищённая форма входа
 * Защита: client-side + server-side фильтр + prepared statements + password_verify
 */
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Server-side фильтр опасных символов и SQL-ключевых слов
    $dangerous = "/['\";#]|--|\/\*|\*\/|\b(OR|AND|SELECT|UNION|INSERT|UPDATE|DELETE|DROP|EXEC|SLEEP)\b/i";
    if (preg_match($dangerous, $login) || preg_match($dangerous, $password)) {
        $error = 'Обнаружены запрещённые символы или ключевые слова.';
    } else {
        // 2. Prepared statement — данные передаются отдельно от SQL
        $stmt = $pdo->prepare('SELECT * FROM `user` WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        // 3. Проверка пароля через password_verify (bcrypt)
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Lab 2</title>
    <link rel="stylesheet" href="assets/style.css">
    <script>
    // Client-side защита
    function validateForm() {
        const login = document.getElementById('login').value;
        const pass  = document.getElementById('password').value;
        const bad   = /['";#]|--/;
        if (bad.test(login) || bad.test(pass)) {
            alert('Запрещённые символы в полях ввода!');
            return false;
        }
        return true;
    }
    </script>
</head>
<body>
<div class="container">
    <h1>Вход в панель администратора</h1>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" onsubmit="return validateForm()">
        <label>Логин
            <input type="text" name="login" id="login" required autocomplete="username">
        </label>
        <label>Пароль
            <input type="password" name="password" id="password" required autocomplete="current-password">
        </label>
        <button type="submit">Войти</button>
    </form>
</div>
</body>
</html>
