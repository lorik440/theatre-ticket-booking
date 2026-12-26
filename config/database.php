<?php
$host = getenv('THEATRE_DB_HOST') ?: '127.0.0.1';
$name = getenv('THEATRE_DB') ?: 'teatri';
$user = getenv('THEATRE_USER') ?: 'root';
$password = getenv('THEATRE_PASSWORD') ?: '';

return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
