<?php
session_name('LAB6SESSID');
session_start();
require_once 'logger.php';
write_log('LOGOUT', 'выход из системы');
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
header('Location: login.php');
exit;
