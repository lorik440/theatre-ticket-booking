<?php
// Pika e nisjes — ngarkohet nga çdo faqe para çdo gjëje tjetër.

require_once __DIR__ . '/error-handler.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");

date_default_timezone_set('Europe/Berlin');

// Ndërto BASE-URL sipas nëse jemi brenda /admin/ ose jo.
$levels = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? 2 : 1;
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'], $levels)), '/') . '/');

require_once __DIR__ . '/language.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/filters.php';
require_once __DIR__ . '/login-rate-limit.php';

$pdo = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/auth.php';

// Parametri ?id=N përdoret nga shumë faqe.
$id = number($_GET['id'] ?? 0);

// Shëno nëse kjo kërkesë është POST (përdoret nga auth.php dhe të gjitha faqet).
$post = $_SERVER['REQUEST_METHOD'] === 'POST';

// Tema ruhet si cookie: 'dark' (parazgjedhje) ose 'light'.
$theme = ($_COOKIE['theme'] ?? '') === 'light' ? 'light' : 'dark';
