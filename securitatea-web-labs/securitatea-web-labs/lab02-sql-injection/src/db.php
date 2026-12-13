<?php
/**
 * Подключение к базе данных lab2
 */
$host = 'localhost';
$db   = 'lab2';
$user = 'root';
$pass = '';          // XAMPP по умолчанию
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // В продакшене не показываем детали
    die('Ошибка подключения к базе данных.');
}
