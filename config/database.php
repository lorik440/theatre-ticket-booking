<?php
$envFile = __DIR__ . '/../database/.env';
$values = [];
if (is_file($envFile)) {
    $values = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($values === false) {
        throw new RuntimeException('Unable to parse database/.env');
    }
}

$setting = static function (string $key, string $default = '') use ($values): string {
    $environmentValue = getenv($key);
    if ($environmentValue !== false && $environmentValue !== '') {
        return $environmentValue;
    }

    return isset($values[$key]) ? (string) $values[$key] : $default;
};

$host = $setting('THEATRE_DB_HOST', '127.0.0.1');
$port = $setting('THEATRE_DB_PORT', '3306');
$name = $setting('THEATRE_DB', 'teatri');
$user = $setting('THEATRE_USER', 'root');
$password = $setting('THEATRE_PASSWORD');

return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
