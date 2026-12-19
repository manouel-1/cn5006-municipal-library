<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';
require_post_csrf();
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $params['path'],
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_destroy();
redirect('index.php');
