<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Dil vetëm nëpërmjet POST (mbron nga logout-i i padëshiruar nëpërmjet linkut).
if (!$post) {
    stopPage(403);
}

$_SESSION = [];

// Fshi cookie-n e sesionit me të njëjtat opsione me të cilat u krijua.
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => BASE,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https',
]);

session_destroy();

header('Location: ' . BASE, true, 303);
