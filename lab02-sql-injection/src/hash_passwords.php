<?php
/**
 * Одноразовый скрипт: хеширует все пароли в таблице user (bcrypt)
 * Запустить один раз через браузер, затем удалить.
 */
require 'db.php';

$plain = [
    'admin'   => 'admin123',
    'evelina' => 'pass456',
    'ion'     => 'qwerty',
    'maria'   => 'maria2024',
    'andrei'  => 'andrei789',
    'elena'   => 'elena321',
    'victor'  => 'victor555',
];

foreach ($plain as $login => $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE `user` SET password = ? WHERE login = ?');
    $stmt->execute([$hash, $login]);
    echo "OK: $login → $hash<br>";
}
echo '<p><strong>Готово. Удалите этот файл.</strong></p>';
