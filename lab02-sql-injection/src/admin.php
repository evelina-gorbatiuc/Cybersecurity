<?php
/**
 * Закрытая панель администратора
 */
session_start();
if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Панель администратора</h1>
    <p>Вы вошли как: <strong><?= htmlspecialchars($_SESSION['login'] ?? 'admin') ?></strong></p>
    <p>Доступ разрешён только после успешной аутентификации.</p>
    <a href="logout.php" class="btn">Выйти</a>
</div>
</body>
</html>
