<?php
/**
 * Журналирование действий пользователей
 */
define('LOG_FILE', __DIR__ . '/logs/app.log');
define('LOG_MAX_SIZE', 1024 * 1024); // 1 МБ
define('LOG_MAX_ARCHIVES', 5);

function log_clean(string $text, int $maxLen = 200): string {
    $text = str_replace(["\r", "\n", "|"], ['', ' ', '/'], $text);
    return mb_substr($text, 0, $maxLen);
}

function rotate_log_if_needed(): void {
    if (!file_exists(LOG_FILE) || filesize(LOG_FILE) < LOG_MAX_SIZE) {
        return;
    }
    $archive = __DIR__ . '/logs/app-' . date('Ymd-His') . '.log';
    rename(LOG_FILE, $archive);

    // Оставляем только N последних архивов
    $files = glob(__DIR__ . '/logs/app-*.log');
    rsort($files);
    foreach (array_slice($files, LOG_MAX_ARCHIVES) as $old) {
        @unlink($old);
    }
}

function write_log(string $event, string $details = ''): void {
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
        // .htaccess для защиты
        file_put_contents(__DIR__ . '/logs/.htaccess', "Require all denied\n");
    }
    rotate_log_if_needed();

    $ip   = $_SERVER['REMOTE_ADDR'] ?? '-';
    $user = !empty($_SESSION['user_id'])
        ? log_clean($_SESSION['login'] ?? '') . '(id=' . (int)$_SESSION['user_id'] . ')'
        : 'гость';
    $role = !empty($_SESSION['role']) ? log_clean($_SESSION['role']) : '-';

    $line = date('Y-m-d H:i:s') . ' | ' . $ip . ' | ' . $user . ' | ' . $role
          . ' | ' . $event . ' | ' . log_clean($details) . PHP_EOL;

    file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);
}
