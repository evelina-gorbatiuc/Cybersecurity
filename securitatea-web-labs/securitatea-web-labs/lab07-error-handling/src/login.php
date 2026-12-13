<?php
session_start();
require 'errors.php';
// Упрощённый вход для демонстрации (в реальном проекте — полная проверка из lab5/6)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user_id'] = 1;
    $_SESSION['login']   = 'admin';
    $_SESSION['role']    = 'администратор';
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <style>
        body{font-family:system-ui;display:flex;min-height:100vh;align-items:center;justify-content:center;background:#f0f2f5}
        .box{background:#fff;padding:2rem;border-radius:12px;width:340px}
        button{width:100%;padding:.7rem;background:#2563eb;color:#fff;border:none;border-radius:6px;cursor:pointer}
    </style>
</head>
<body>
<div class="box">
    <h1>Вход (демо Lab 7)</h1>
    <form method="post">
        <p>Для демо: любой логин/пароль → вход как admin</p>
        <button type="submit">Войти как admin</button>
    </form>
</div>
</body>
</html>
