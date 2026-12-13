<?php
/**
 * Временная страница для демонстрации ошибок.
 * После проверки — УДАЛИТЬ.
 */
require 'errors.php';

$type = $_GET['type'] ?? '';

echo '<h1>Тест ошибок (удалить после проверки)</h1>';
echo '<ul>
    <li><a href="?type=warning">Warning (несуществующая переменная)</a></li>
    <li><a href="?type=exception">Exception (несуществующая функция)</a></li>
    <li><a href="?type=db">Ошибка БД (несуществующая таблица)</a></li>
</ul>';

if ($type === 'warning') {
    echo $undefined_variable; // WARNING
    echo '<p>Страница продолжила работу после warning.</p>';
}

if ($type === 'exception') {
    non_existent_function(); // EXCEPTION в PHP 8
}

if ($type === 'db') {
    $pdo = new PDO('mysql:host=localhost;dbname=lab5', 'root', '');
    $pdo->query('SELECT * FROM table_that_does_not_exist');
}
