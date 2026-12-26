<?php
$envFile = __DIR__ . '/../database/.env';
if (is_file($envFile)) {
    $values = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($values === false) {
        throw new RuntimeException('Unable to parse database/.env');
    }

    foreach (['THEATRE_DB_HOST', 'THEATRE_DB', 'THEATRE_USER', 'THEATRE_PASSWORD'] as $key) {
        if (getenv($key) === false && array_key_exists($key, $values)) {
            putenv($key . '=' . $values[$key]);
        }
    }
}

$host = getenv('THEATRE_DB_HOST') ?: '127.0.0.1';
$name = getenv('THEATRE_DB') ?: 'teatri';
$user = getenv('THEATRE_USER') ?: 'root';
$password = getenv('THEATRE_PASSWORD') ?: '';

return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
