<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <style>
        body { font-family: system-ui; padding: 2rem; }
        a { color: #2563eb; }
    </style>
</head>
<body>
    <h1>Панель администратора</h1>
    <p>Вы вошли как: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong></p>
    <p>Пароли в базе хранятся в виде bcrypt-хешей.</p>
    <p><a href="logout.php">Выйти</a></p>
</body>
</html>
