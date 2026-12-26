<?php
// Menaxhimi i sesionit, CSRF dhe autorizimit.

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_name('skena');
session_set_cookie_params([
    'path'     => BASE,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https',
]);
session_start();

// Skado sesionin pas 30 minutash mospërdorimi.
if (time() - ($_SESSION['active'] ?? time()) > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['active'] = time();

// Gjenero token CSRF nëse nuk ekziston.
$_SESSION['token'] ??= bin2hex(random_bytes(32));

// Printo fushën e fshehur CSRF për formularet.
function token(): void
{
    echo '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

// Për çdo POST, verifiko token CSRF.
if ($post && !hash_equals($_SESSION['token'], field('token'))) {
    stopPage(403);
}

// Ngarko të dhënat e përdoruesit nga baza nëse ka sesion aktiv.
$user = isset($_SESSION['user_id'])
    ? sql(
        'SELECT id, emri_plote, roli, datelindja
         FROM perdoruesit
         WHERE id = ? AND aktiv = 1',
        [$_SESSION['user_id']]
      )->fetch()
    : null;

// Nëse sesioni është i vjetëruar (llogaria u çaktivizua), pastro sesionin.
if (isset($_SESSION['user_id']) && !$user) {
    unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['orders']);
    session_regenerate_id(true);
}

$admin = ($user['roli'] ?? '') === 'admin';

// Kërko që përdoruesi të jetë i kyçur; ridrejto te login nëse jo.
function requireUser(): void
{
    global $user;
    if (!$user) {
        go('login.php', tr('Hyr në llogari për të vazhduar.'));
    }
}

// Kërko rol administratori; kthen 403 nëse roli nuk lejon.
function requireAdmin(): void
{
    global $admin;
    requireUser();
    if (!$admin) {
        stopPage(403);
    }
}
