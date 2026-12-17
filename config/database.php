<?php
$name = getenv('THEATRE_DB') ?: 'teatri';
return new PDO("mysql:host=127.0.0.1;dbname=$name;charset=utf8mb4",
    getenv('THEATRE_USER') ?: 'root', getenv('THEATRE_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
