<?php
/**
 * Гостевая книга — защита от XSS
 */
require 'db.php';

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user    = trim($_POST['user'] ?? '');
    $email   = trim($_POST['e_mail'] ?? '');
    $text    = trim($_POST['text_message'] ?? '');

    // Server-side фильтр HTML-тегов
    if (preg_match('/<[^>]*>/', $user) || preg_match('/<[^>]*>/', $email) || preg_match('/<[^>]*>/', $text)) {
        $error = 'HTML-теги запрещены.';
    } elseif ($user === '' || $text === '' || $email === '') {
        $error = 'Заполните все поля.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO guest (user, text_message, e_mail) VALUES (?, ?, ?)');
        $stmt->execute([$user, $text, $email]);
        $message = 'Сообщение добавлено.';
        // PRG — чтобы не дублировать при обновлении
        header('Location: index.php?ok=1');
        exit;
    }
}

if (isset($_GET['ok'])) {
    $message = 'Сообщение добавлено.';
}

$messages = $pdo->query('SELECT * FROM guest ORDER BY data_time_message DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостевая книга — Lab 3</title>
    <link rel="stylesheet" href="assets/style.css">
    <script>
    function validateForm() {
        const fields = ['user', 'e_mail', 'text_message'];
        for (const id of fields) {
            if (/[<>]/.test(document.getElementById(id).value)) {
                alert('HTML-теги запрещены!');
                return false;
            }
        }
        return true;
    }
    </script>
</head>
<body>
<div class="container">
    <h1>Гостевая книга</h1>

    <?php if ($message): ?>
        <div class="success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" onsubmit="return validateForm()">
        <label>Имя
            <input type="text" name="user" id="user" required maxlength="100">
        </label>
        <label>E-mail
            <input type="email" name="e_mail" id="e_mail" required maxlength="100">
        </label>
        <label>Сообщение
            <textarea name="text_message" id="text_message" rows="4" required></textarea>
        </label>
        <button type="submit">Отправить</button>
    </form>

    <h2>Сообщения</h2>
    <?php if (empty($messages)): ?>
        <p class="muted">Пока нет сообщений.</p>
    <?php else: ?>
        <?php foreach ($messages as $row): ?>
            <div class="msg">
                <div class="meta">
                    <strong><?= htmlspecialchars($row['user']) ?></strong>
                    &lt;<?= htmlspecialchars($row['e_mail']) ?>&gt;
                    <span><?= htmlspecialchars($row['data_time_message']) ?></span>
                </div>
                <div class="text"><?= htmlspecialchars($row['text_message']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
