<?php
/**
 * config/database.php
 * Lidhja me databazën përmes PDO.
 * Vetëm për XAMPP lokal (root pa fjalëkalim). Në hosting përdorni përdorues të veçantë.
 * Përdorimi: $pdo = require __DIR__ . '/../config/database.php';
 */

$host     = '127.0.0.1';
$port     = 3306;
$database = 'teatri';
$username = 'root';
$password = '';

$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

try {
    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // gabimet hidhen si exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // rezultatet si array asociativ
        PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statements të vërteta (kundër SQL injection)
    ]);
} catch (PDOException $e) {
    // Gabimi i detajuar shkon vetëm në log, jo te përdoruesi
    error_log('Lidhja me databazen deshtoi: ' . $e->getCode());
    throw new RuntimeException('Lidhja me databazën dështoi.', 0, $e);
}
