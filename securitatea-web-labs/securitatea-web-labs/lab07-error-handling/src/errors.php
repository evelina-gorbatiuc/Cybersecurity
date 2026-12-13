<?php
/**
 * Централизованная обработка ошибок
 * Подключать в самом начале каждого скрипта: require 'errors.php';
 */

define('DEBUG_MODE', false); // true = разработка, false = продакшен
define('ERROR_LOG_FILE', __DIR__ . '/logs/errors.log');

if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
    file_put_contents(__DIR__ . '/logs/.htaccess', "Require all denied\n");
}

function log_clean(string $text, int $maxLen = 300): string {
    $text = str_replace(["\r", "\n", "|"], ['', ' ', '/'], $text);
    return mb_substr($text, 0, $maxLen);
}

function write_error_log(string $level, string $message, string $file, int $lineNo): void {
    $ip   = $_SERVER['REMOTE_ADDR'] ?? '-';
    $user = !empty($_SESSION['user_id'])
        ? log_clean($_SESSION['login'] ?? '') . '(id=' . (int)$_SESSION['user_id'] . ')'
        : 'гость';

    $entry = date('Y-m-d H:i:s') . ' | ' . $ip . ' | ' . $user . ' | ' . $level
           . ' | ' . log_clean($message, 300) . ' | ' . basename($file) . ':' . $lineNo . PHP_EOL;

    @file_put_contents(ERROR_LOG_FILE, $entry, FILE_APPEND | LOCK_EX);
}

function show_error_page(): void {
    // Статическая страница — не зависит от PHP/БД
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    readfile(__DIR__ . '/error.html');
    exit;
}

// Отключаем стандартный вывод ошибок
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
error_reporting(E_ALL);

// Предупреждения, notices, deprecated
set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline) {
    $map = [
        E_WARNING      => 'WARNING',
        E_NOTICE       => 'NOTICE',
        E_USER_WARNING => 'WARNING',
        E_USER_NOTICE  => 'NOTICE',
        E_DEPRECATED   => 'DEPRECATED',
        E_USER_DEPRECATED => 'DEPRECATED',
    ];
    $level = $map[$errno] ?? 'WARNING';
    write_error_log($level, $errstr, $errfile, $errline);

    // В DEBUG показываем, иначе молчим (страница продолжает работать)
    if (DEBUG_MODE) {
        return false; // стандартный обработчик
    }
    return true; // подавили
});

// Исключения
set_exception_handler(function (Throwable $e) {
    write_error_log('EXCEPTION', $e->getMessage(), $e->getFile(), $e->getLine());
    if (DEBUG_MODE) {
        echo '<pre>' . htmlspecialchars((string)$e) . '</pre>';
        exit;
    }
    show_error_page();
});

// Фатальные ошибки
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        write_error_log('FATAL', $error['message'], $error['file'], $error['line']);
        if (!DEBUG_MODE) {
            show_error_page();
        }
    }
});
