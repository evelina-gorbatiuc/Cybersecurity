<?php
/**
 * Одноразовый скрипт: заменяет plain-text пароли на bcrypt-хеши
 */
require 'db.php';

$result = $pdo->query('SELECT id, password FROM `user`');
while ($row = $result->fetch()) {
    // Уже хеш — пропускаем
    if (strpos($row['password'], '$2y$') === 0) {
        continue;
    }
    $hash = password_hash($row['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE `user` SET password = ? WHERE id = ?');
    $stmt->execute([$hash, $row['id']]);
    echo "ID {$row['id']}: захеширован<br>";
}
echo '<p><strong>Готово. Удалите этот файл.</strong></p>';
